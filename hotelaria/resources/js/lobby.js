document.addEventListener('DOMContentLoaded', () => {
    // Referências das tabelas (IDs mantidos para não quebrar o HTML)
    const cadastroTableBody = document.getElementById('cadastroTableBody');
    const quartoTableBody = document.getElementById('quartoTableBody');
    const reservaTableBody = document.getElementById('reservaTableBody');
    const hospTableBody = document.getElementById('hospedagemTableBody');

    // Filtros globais
    let currentHospFilter = 'ativa';
    let currentQuartoFilter = 'todos';
    let currentReservaFilter = 'pendente';
    let idHospedagemParaFinalizar = null;

    // Token de Segurança do Laravel (Adicione <meta name="csrf-token" content="{{ csrf_token() }}"> no seu layout)
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    const fetchDataAndRender = async () => {
        const activeTab = document.querySelector('.nav-link.active')?.id;
        let searchTerm = '';

        if (activeTab === 'cadastros-tab') searchTerm = document.getElementById('cadastroSearchInput')?.value || '';
        else if (activeTab === 'quartos-tab') searchTerm = document.getElementById('quartoSearchInput')?.value || '';
        else if (activeTab === 'reservas-tab') searchTerm = document.getElementById('reservaSearchInput')?.value || '';
        else if (activeTab === 'hospedagens-tab') searchTerm = document.getElementById('hospedagemSearchInput')?.value || '';

        try {
            // ROTA LARAVEL: Chamamos o método index do LobbyController que retorna JSON
            const url = `/api/lobby/dados?search=${encodeURIComponent(searchTerm)}&status=${currentHospFilter}&reservaStatus=${currentReservaFilter}`;
            const response = await fetch(url);
            const data = await response.json();

            // data.cadastros, data.quartos, etc., agora vêm do LobbyController
            renderCadastros(data.cadastros);
            renderQuartos(data.quartos);
            renderReservas(data.reservas);
            renderHospedagens(data.hospedagens);
            
        } catch (error) { console.error('Erro ao carregar lobby:', error); }
    };

    const renderCadastros = (cadastros) => {
        if (!cadastroTableBody) return;
        cadastroTableBody.innerHTML = cadastros.length ? '' : '<tr><td colspan="4" class="text-center">Nenhum cadastro encontrado.</td></tr>';
        cadastros.forEach(c => {
            cadastroTableBody.innerHTML += `
            <tr>
                <td>${c.full_name}</td>
                <td>${c.cpf_cnpj}</td>
                <td>${c.tipo || 'Hóspede'}</td>
                <td class="text-center">
                    <a href="/cadastros/${c.cadastro_id}/edit" class="btn btn-sm btn-primary"><i class="fas fa-user-edit"></i></a>
                    <button onclick="gerarPDFCliente(${c.cadastro_id})" class="btn btn-sm btn-danger ms-1"><i class="fas fa-file-pdf"></i></button>
                </td>
            </tr>`;
        });
    };

    const renderQuartos = (quartos) => {
        if (!quartoTableBody) return;
        quartoTableBody.innerHTML = '';
        const filtrados = quartos.filter(q => {
            if (currentQuartoFilter === 'todos') return true;
            if (currentQuartoFilter === 'livre') return q.room_status === 'livre' && q.clean_status === 'limpo';
            if (currentQuartoFilter === 'ocupado') return q.room_status === 'ocupado';
            if (currentQuartoFilter === 'sujo') return q.clean_status === 'sujo';
            return true;
        });
        filtrados.forEach(q => {
            const rowClass = q.room_status === 'ocupado' ? 'status-ocupado' : (q.clean_status === 'sujo' ? 'status-sujo' : 'status-livre');
            const btnDisable = (q.room_status === 'ocupado' || q.clean_status === 'limpo') ? 'disabled' : '';
            quartoTableBody.innerHTML += `
                <tr class="${rowClass}">
                    <td>#${q.numero}</td>
                    <td>${q.room_type}</td>
                    <td><span class="badge ${q.room_status === 'ocupado' ? 'badge-ocupado' : 'badge-limpo'}">${q.room_status.toUpperCase()}</span></td>
                    <td><span class="badge ${q.clean_status === 'sujo' ? 'badge-sujo' : 'badge-limpo'}">${q.clean_status.toUpperCase()}</span></td>
                    <td>${q.hospede_atual || '---'}</td>
                    <td class="text-center">
                        <button onclick="realizarLimpeza(${q.quarto_id})" class="btn btn-sm btn-outline-success" ${btnDisable}><i class="fas fa-broom"></i> Limpeza</button>
                        <a href="/quartos/${q.quarto_id}/edit" class="btn btn-sm btn-primary ms-1"><i class="fas fa-cog"></i></a>
                    </td>
                </tr>`;
        });
    };

    // Funções de Ação com URLs do Laravel
    window.realizarLimpeza = async (id) => {
        if (!confirm("Confirmar limpeza deste quarto?")) return;
        const res = await fetch(`/api/zeladoria/${id}/limpar`, { 
            method: 'POST', 
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json' }
        });
        if ((await res.json()).success) fetchDataAndRender();
    };

    window.finalizarEstadia = async (id) => {
        idHospedagemParaFinalizar = id;
        try {
            // Rota de busca de dados da hospedagem para o checkout
            const res = await fetch(`/api/hospedagem/${id}/dados-checkout`);
            const result = await res.json();

            if (result.success) {
                const h = result.data;
                document.getElementById('checkoutNome').innerHTML = `${h.cliente.full_name}`;
                document.getElementById('checkoutQuarto').innerText = h.quarto.numero;
                document.getElementById('checkoutPeriodo').innerText = `${h.data_checkin} até ${h.data_checkout}`;
                
                let htmlConsumo = '';
                let totalConsumoVal = 0;
                
                result.consumos.forEach(c => {
                    const sub = c.quantidade * c.preco_unitario_pago;
                    totalConsumoVal += sub;
                    htmlConsumo += `<tr><td>${c.produto.nome}</td><td>${c.quantidade}</td><td>R$ ${c.preco_unitario_pago}</td><td class="text-end">R$ ${sub.toFixed(2)}</td></tr>`;
                });

                document.getElementById('checkoutListaConsumo').innerHTML = htmlConsumo || '<tr><td colspan="4" class="text-center">Sem consumo.</td></tr>';
                document.getElementById('checkoutTotalConsumo').innerText = `R$ ${totalConsumoVal.toFixed(2)}`;
                document.getElementById('checkoutTotalGeral').innerText = `R$ ${(parseFloat(h.total) + totalConsumoVal).toFixed(2)}`;

                new bootstrap.Modal(document.getElementById('modalCheckout')).show();
            }
        } catch (e) { alert("Erro ao carregar checkout."); }
    };

    document.getElementById('btnConfirmarCheckout')?.addEventListener('click', async () => {
        if (!idHospedagemParaFinalizar) return;
        const res = await fetch(`/hospedagem/${idHospedagemParaFinalizar}/checkout`, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'Content-Type': 'application/json' }
        });
        const result = await res.json();
        if (result.success) {
            bootstrap.Modal.getInstance(document.getElementById('modalCheckout')).hide();
            fetchDataAndRender();
        }
    });

    // Listeners e inicialização (Mantidos iguais)
    document.querySelectorAll('.filter-reserva, .filter-hosp, .filter-quarto').forEach(btn => {
        btn.addEventListener('click', function () {
            this.parentElement.querySelectorAll('button').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            if (this.classList.contains('filter-reserva')) currentReservaFilter = this.dataset.status;
            else if (this.classList.contains('filter-hosp')) currentHospFilter = this.dataset.status;
            else if (this.classList.contains('filter-quarto')) currentQuartoFilter = this.dataset.filter;
            fetchDataAndRender();
        });
    });

    fetchDataAndRender();
});

// Funções de PDF usando as rotas do RelatorioController
window.gerarPDF = (id) => window.open(`/relatorios/hospedagem/${id}/pdf`, '_blank');
window.gerarPDFCliente = (id) => window.open(`/relatorios/cliente/${id}/pdf`, '_blank');
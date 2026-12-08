<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f4f6fb">
    <title>Dashboard - Atendimento</title>
    <link rel="stylesheet" href="/assets/css/dashboard.css">
</head>
<body>
    <div class="dashboard">
        <aside class="sidebar" id="sidebar">
            <div class="brand">
                <div class="brand-mark">IA</div>
                <div>
                    <strong>Support Desk</strong>
                    <small>Central de atendimento</small>
                </div>
            </div>

            <nav class="nav" aria-label="Menu principal">
                <a class="nav-link active" href="/dashboard">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M4 13h6V4H4v9Zm0 7h6v-4H4v4Zm10 0h6v-9h-6v9Zm0-16v4h6V4h-6Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                    Visão geral
                </a>
                <a class="nav-link" href="#">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M4 5h16v12H8l-4 3V5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                    Chamados
                    <span class="nav-badge">12</span>
                </a>
                <a class="nav-link" href="#">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M16 20v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2m7-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm13 10v-2a4 4 0 0 0-3-3.87M16 2.13a4 4 0 0 1 0 7.75" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Clientes
                </a>
                <a class="nav-link" href="#">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M3 3v18h18M7 16l4-4 3 2 5-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Relatórios
                </a>
                <a class="nav-link" href="#">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M12 15.5A3.5 3.5 0 1 0 12 8a3.5 3.5 0 0 0 0 7.5ZM19.4 15a1.7 1.7 0 0 0 .34 1.88l.06.06-1.86 1.86-.06-.06A1.7 1.7 0 0 0 16 18.4a1.7 1.7 0 0 0-1 .6 1.7 1.7 0 0 0-.4 1.1V20h-2.64v-.1A1.7 1.7 0 0 0 10.9 18.4a1.7 1.7 0 0 0-1.88.34l-.06.06-1.86-1.86.06-.06A1.7 1.7 0 0 0 7.5 15a1.7 1.7 0 0 0-.6-1 1.7 1.7 0 0 0-1.1-.4H5.7V11h.1A1.7 1.7 0 0 0 7.5 9.9a1.7 1.7 0 0 0-.34-1.88l-.06-.06L8.96 6.1l.06.06A1.7 1.7 0 0 0 10.9 6a1.7 1.7 0 0 0 1-.6 1.7 1.7 0 0 0 .4-1.1V4h2.64v.1A1.7 1.7 0 0 0 16 5.6a1.7 1.7 0 0 0 1.88-.34l.06-.06 1.86 1.86-.06.06A1.7 1.7 0 0 0 19.4 9a1.7 1.7 0 0 0 .6 1 1.7 1.7 0 0 0 1.1.4h.1v2.64h-.1A1.7 1.7 0 0 0 19.4 15Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    Configurações
                </a>
            </nav>

            <div class="sidebar-footer">
                <div class="agent">
                    <div class="agent-avatar">GS</div>
                    <div>
                        <strong>Gabriel Santos</strong>
                        <small>Administrador</small>
                    </div>
                </div>
            </div>
        </aside>

        <main class="main">
            <header class="topbar">
                <button class="icon-button mobile-menu" id="mobile-menu" type="button" aria-label="Abrir menu">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                </button>
                <div class="topbar-copy">
                    <h1>Visão geral</h1>
                    <p>Terça-feira, 8 de dezembro</p>
                </div>
                <div class="topbar-actions">
                    <button class="icon-button" type="button" aria-label="Notificações">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9ZM10 21h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                    <a class="primary-button" href="/" style="text-decoration:none;">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M4 5h16v12H8l-4 3V5Z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/></svg>
                        <span>Atendimento IA</span>
                    </a>
                </div>
            </header>

            <section class="metrics" aria-label="Resumo do atendimento">
                <article class="metric-card">
                    <div class="metric-top">
                        Chamados abertos
                        <span class="metric-icon blue">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M4 5h16v12H8l-4 3V5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                        </span>
                    </div>
                    <div class="metric-value"><strong>24</strong><span>+12%</span></div>
                </article>
                <article class="metric-card">
                    <div class="metric-top">
                        Em andamento
                        <span class="metric-icon orange">
                            <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/><path d="M12 7v5l3 2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                        </span>
                    </div>
                    <div class="metric-value"><strong>12</strong><span>+3%</span></div>
                </article>
                <article class="metric-card">
                    <div class="metric-top">
                        Alta prioridade
                        <span class="metric-icon red">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M12 3 3 20h18L12 3Zm0 6v5m0 3v.1" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                    </div>
                    <div class="metric-value"><strong>5</strong><span>Requer ação</span></div>
                </article>
                <article class="metric-card">
                    <div class="metric-top">
                        Resolvidos hoje
                        <span class="metric-icon green">
                            <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/><path d="m8 12 3 3 5-6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </span>
                    </div>
                    <div class="metric-value"><strong>18</strong><span>+8%</span></div>
                </article>
            </section>

            <section class="workspace">
                <article class="panel">
                    <header class="panel-header">
                        <div class="tabs" role="tablist" aria-label="Filtrar chamados">
                            <button class="tab active" type="button" data-filter="all">Todos <span>24</span></button>
                            <button class="tab" type="button" data-filter="open">Abertos <span>8</span></button>
                            <button class="tab" type="button" data-filter="pending">Pendentes <span>7</span></button>
                            <button class="tab" type="button" data-filter="resolved">Resolvidos <span>9</span></button>
                        </div>
                        <label class="search">
                            <svg viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="6" stroke="currentColor" stroke-width="2"/><path d="m16 16 4 4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                            <input id="ticket-search" type="search" placeholder="Buscar chamado">
                        </label>
                    </header>

                    <div class="ticket-list" id="ticket-list">
                        <article class="ticket" data-status="open" data-search="mariana costa falha ao finalizar pagamento cobrança">
                            <span class="priority-bar urgent"></span>
                            <div class="customer-avatar">MC</div>
                            <div class="ticket-main">
                                <strong>#2841 — Falha ao finalizar pagamento</strong>
                                <p>Mariana Costa · Cobrança · há 8 min</p>
                            </div>
                            <div class="ticket-meta"><strong>Mariana Costa</strong><span>Cliente Premium</span></div>
                            <span class="priority urgent">Urgente</span>
                            <span class="status open">Aberto</span>
                        </article>

                        <article class="ticket" data-status="pending" data-search="ricardo lima acesso bloqueado conta">
                            <span class="priority-bar high"></span>
                            <div class="customer-avatar">RL</div>
                            <div class="ticket-main">
                                <strong>#2840 — Acesso bloqueado após login</strong>
                                <p>Ricardo Lima · Conta · há 18 min</p>
                            </div>
                            <div class="ticket-meta"><strong>Ricardo Lima</strong><span>Plano Empresarial</span></div>
                            <span class="priority high">Alta</span>
                            <span class="status pending">Pendente</span>
                        </article>

                        <article class="ticket" data-status="open" data-search="ana beatriz solicitacao de alteracao fiscal">
                            <span class="priority-bar medium"></span>
                            <div class="customer-avatar">AB</div>
                            <div class="ticket-main">
                                <strong>#2839 — Solicitação de alteração fiscal</strong>
                                <p>Ana Beatriz · Financeiro · há 32 min</p>
                            </div>
                            <div class="ticket-meta"><strong>Ana Beatriz</strong><span>Cliente Básico</span></div>
                            <span class="priority medium">Média</span>
                            <span class="status open">Aberto</span>
                        </article>

                        <article class="ticket" data-status="pending" data-search="joao silva integracao api tecnica">
                            <span class="priority-bar high"></span>
                            <div class="customer-avatar">JS</div>
                            <div class="ticket-main">
                                <strong>#2837 — Erro na integração da API</strong>
                                <p>João Silva · Técnico · há 1 h</p>
                            </div>
                            <div class="ticket-meta"><strong>João Silva</strong><span>Plano Empresarial</span></div>
                            <span class="priority high">Alta</span>
                            <span class="status pending">Pendente</span>
                        </article>

                        <article class="ticket" data-status="resolved" data-search="camila oliveira duvida cadastro clientes">
                            <span class="priority-bar low"></span>
                            <div class="customer-avatar">CO</div>
                            <div class="ticket-main">
                                <strong>#2835 — Dúvida sobre cadastro de clientes</strong>
                                <p>Camila Oliveira · Dúvidas · há 2 h</p>
                            </div>
                            <div class="ticket-meta"><strong>Camila Oliveira</strong><span>Plano Pro</span></div>
                            <span class="priority low">Baixa</span>
                            <span class="status resolved">Resolvido</span>
                        </article>

                        <article class="ticket" data-status="resolved" data-search="pedro henrique boleto segunda via financeiro">
                            <span class="priority-bar low"></span>
                            <div class="customer-avatar">PH</div>
                            <div class="ticket-main">
                                <strong>#2833 — Solicitação de segunda via</strong>
                                <p>Pedro Henrique · Financeiro · há 3 h</p>
                            </div>
                            <div class="ticket-meta"><strong>Pedro Henrique</strong><span>Cliente Básico</span></div>
                            <span class="priority low">Baixa</span>
                            <span class="status resolved">Resolvido</span>
                        </article>
                        <div class="empty-state" id="empty-state">Nenhum chamado encontrado.</div>
                    </div>
                </article>

                <aside class="side-column">
                    <article class="aside-card">
                        <h2>Chamados por prioridade</h2>
                        <div class="distribution">
                            <div class="distribution-row">
                                <span>Urgente</span>
                                <div class="bar"><span style="width:72%;background:#df6267"></span></div>
                                <strong>5</strong>
                            </div>
                            <div class="distribution-row">
                                <span>Alta</span>
                                <div class="bar"><span style="width:58%;background:#ed9b55"></span></div>
                                <strong>7</strong>
                            </div>
                            <div class="distribution-row">
                                <span>Média</span>
                                <div class="bar"><span style="width:42%;background:#7280df"></span></div>
                                <strong>8</strong>
                            </div>
                            <div class="distribution-row">
                                <span>Baixa</span>
                                <div class="bar"><span style="width:28%;background:#63ae82"></span></div>
                                <strong>4</strong>
                            </div>
                        </div>
                    </article>

                    <article class="aside-card">
                        <h2>Equipe online</h2>
                        <div class="team-list">
                            <div class="team-member">
                                <div class="customer-avatar">GS</div>
                                <div><strong>Gabriel Santos</strong><span>5 atendimentos</span></div>
                                <em>Online</em>
                            </div>
                            <div class="team-member">
                                <div class="customer-avatar">LF</div>
                                <div><strong>Luiza Ferreira</strong><span>4 atendimentos</span></div>
                                <em>Online</em>
                            </div>
                            <div class="team-member">
                                <div class="customer-avatar">RM</div>
                                <div><strong>Rafael Mendes</strong><span>3 atendimentos</span></div>
                                <em>Online</em>
                            </div>
                        </div>
                    </article>
                </aside>
            </section>
        </main>
    </div>

    <script>
        const tabs = document.querySelectorAll('.tab');
        const tickets = document.querySelectorAll('.ticket');
        const searchInput = document.querySelector('#ticket-search');
        const emptyState = document.querySelector('#empty-state');
        let activeFilter = 'all';

        function filterTickets() {
            const term = searchInput.value.trim().toLowerCase();
            let visible = 0;

            tickets.forEach((ticket) => {
                const statusMatch = activeFilter === 'all' || ticket.dataset.status === activeFilter;
                const searchMatch = !term || ticket.dataset.search.includes(term);
                const shouldShow = statusMatch && searchMatch;
                ticket.classList.toggle('hidden', !shouldShow);
                if (shouldShow) visible++;
            });

            emptyState.classList.toggle('visible', visible === 0);
        }

        tabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                tabs.forEach((item) => item.classList.remove('active'));
                tab.classList.add('active');
                activeFilter = tab.dataset.filter;
                filterTickets();
            });
        });

        searchInput.addEventListener('input', filterTickets);

        const sidebar = document.querySelector('#sidebar');
        document.querySelector('#mobile-menu').addEventListener('click', () => {
            sidebar.classList.toggle('open');
        });
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="pt-br" class="no-js">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechSolv | Software sob medida para a sua empresa</title>
    <meta name="description"
        content="TechSolv desenvolve software sob medida: sistemas web, aplicativos, integrações e automações criados para a realidade de cada empresa e de cada segmento.">
    <meta name="theme-color" content="#0B2D47">

    <link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg?v=<?= filemtime(__DIR__ . '/assets/img/favicon.svg') ?>">
    <link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png?v=<?= filemtime(__DIR__ . '/assets/img/apple-touch-icon.png') ?>">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500&family=Instrument+Sans:wght@400;500;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/assets/css/style.css') ?>">
</head>

<body data-bs-spy="scroll" data-bs-target="#main-nav" data-bs-root-margin="0px 0px -40%">
    <a class="skip-link" href="#conteudo">Pular para o conteúdo</a>

    <!-- ===================== NAVBAR ===================== -->
    <nav id="main-nav" class="navbar navbar-expand-lg fixed-top" aria-label="Navegação principal">
        <div class="container">
            <a class="navbar-brand brand" href="#inicio" aria-label="TechSolv, início">
                <img src="assets/img/logo.svg" alt="TechSolv" width="153" height="40">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Abrir menu">
                <i class="bi bi-list" aria-hidden="true"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link active" href="#inicio">Início</a></li>
                    <li class="nav-item"><a class="nav-link" href="#servicos">Soluções</a></li>
                    <li class="nav-item"><a class="nav-link" href="#segmentos">Segmentos</a></li>
                    <li class="nav-item"><a class="nav-link" href="#como-funciona">Como trabalhamos</a></li>
                    <li class="nav-item"><a class="nav-link" href="#sobre">Quem somos</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contato">Contato</a></li>
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <a class="btn btn-accent btn-sm" href="#contato">Solicitar orçamento</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ===================== HERO ===================== -->
    <header id="inicio" class="hero">
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-5 hero-copy">
                    <p class="hero-meta">Software sob medida · Porto Velho/RO</p>
                    <h1 class="hero-title">O sistema que a sua empresa precisa, feito <span class="measured">sob
                            medida</span></h1>
                    <p class="hero-lead">Sistemas de gestão, aplicativos, integrações e automações desenhados a
                        partir dos processos da sua empresa, e não o contrário</p>
                    <div class="hero-actions">
                        <a href="#contato" class="btn btn-accent btn-lg">Solicitar orçamento</a>
                        <a href="#servicos" class="btn btn-ghost btn-lg">Ver soluções</a>
                    </div>
                </div>

                <div class="col-lg-7">
                    <!-- Prévia de um sistema sob medida, anotada como uma prancha técnica -->
                    <figure class="blueprint" role="img"
                        aria-label="Exemplo de sistema sob medida: a agenda de uma clínica com 14 atendimentos no dia, confirmações e integração com o financeiro">
                        <div class="dim dim-top" aria-hidden="true"><span>feito para o fluxo da clínica</span></div>

                        <div class="app" aria-hidden="true">
                            <div class="app-bar">
                                <span class="app-name"><i class="bi bi-heart-pulse"></i> Clínica Bem Viver</span>
                                <span class="app-date">qui, 17 dez</span>
                            </div>
                            <div class="app-body">
                                <ul class="app-nav">
                                    <li class="is-active"><i class="bi bi-calendar3"></i> Agenda</li>
                                    <li><i class="bi bi-people"></i> Pacientes</li>
                                    <li><i class="bi bi-cash-stack"></i> Financeiro</li>
                                    <li><i class="bi bi-graph-up"></i> Relatórios</li>
                                </ul>
                                <div class="app-main">
                                    <div class="app-head">
                                        <div>
                                            <strong>Agenda de hoje</strong>
                                            <span>14 atendimentos · 3 profissionais</span>
                                        </div>
                                        <span class="app-sync"><i class="bi bi-arrow-repeat"></i> financeiro</span>
                                    </div>
                                    <ul class="app-list">
                                        <li><time>08:00</time><b>Ana Ribeiro</b><span>Consulta · Dra. Lima</span><em class="st st-ok">Confirmado</em></li>
                                        <li><time>08:30</time><b>Carlos Menezes</b><span>Retorno · Dr. Prado</span><em class="st st-ok">Confirmado</em></li>
                                        <li class="is-now"><time>09:00</time><b>Juliana Castro</b><span>Exame · Dra. Lima</span><em class="st st-now">Em atendimento</em></li>
                                        <li class="has-note"><time>09:30</time><b>Roberto Alves</b><span>Consulta · Dr. Prado</span><em class="st st-wait">Lembrete enviado</em></li>
                                        <li class="app-hide-sm"><time>10:00</time><b>Marina Duarte</b><span>Consulta · Dra. Souza</span><em class="st st-ok">Confirmado</em></li>
                                    </ul>
                                    <div class="app-foot">
                                        <span>Confirmados</span>
                                        <span class="app-track"><span></span></span>
                                        <span class="app-num">11 de 14</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="dim-note" aria-hidden="true"><span>confirmação automática por lembrete</span></div>
                    </figure>
                </div>
            </div>
        </div>
    </header>

    <main id="conteudo">
        <!-- ===================== BENEFÍCIOS ===================== -->
        <section class="benefits" aria-label="Benefícios">
            <div class="container">
                <ul class="benefit-row list-unstyled">
                    <li><i class="bi bi-rulers" aria-hidden="true"></i>
                        <div><strong>Sob medida</strong><span>Do jeito do seu negócio</span></div>
                    </li>
                    <li><i class="bi bi-diagram-3" aria-hidden="true"></i>
                        <div><strong>Integrado</strong><span>Conversa com seus sistemas</span></div>
                    </li>
                    <li><i class="bi bi-arrows-angle-expand" aria-hidden="true"></i>
                        <div><strong>Escalável</strong><span>Cresce com a empresa</span></div>
                    </li>
                    <li><i class="bi bi-headset" aria-hidden="true"></i>
                        <div><strong>Suporte</strong><span>Equipe próxima de você</span></div>
                    </li>
                </ul>
            </div>
        </section>

        <!-- ===================== SOLUÇÕES ===================== -->
        <section id="servicos" class="section">
            <div class="container">
                <div class="section-head split reveal">
                    <div>
                        <span class="cota">Soluções</span>
                        <h2 class="section-title">Seis tipos de projeto, todos começando do zero</h2>
                    </div>
                    <p class="section-sub">Cada projeto parte do seu problema. Você recebe uma ferramenta pensada
                        para a rotina da sua equipe e para os objetivos do seu negócio.</p>
                </div>
                <div class="spec-grid reveal">
                    <article class="spec">
                        <i class="bi bi-window-stack" aria-hidden="true"></i>
                        <h3>Sistemas web de gestão</h3>
                        <p>Controle de cadastros, estoque, vendas, agendamentos, financeiro e o que mais a sua
                            operação exigir, acessível de qualquer lugar.</p>
                    </article>
                    <article class="spec">
                        <i class="bi bi-phone" aria-hidden="true"></i>
                        <h3>Aplicativos</h3>
                        <p>Apps para clientes, equipes de campo ou uso interno, com a sua marca e as funções que
                            fazem sentido para o seu público.</p>
                    </article>
                    <article class="spec">
                        <i class="bi bi-plug" aria-hidden="true"></i>
                        <h3>Integrações e APIs</h3>
                        <p>Conectamos os sistemas que você já usa, como ERPs, planilhas, plataformas e serviços
                            externos, para acabar com o retrabalho.</p>
                    </article>
                    <article class="spec">
                        <i class="bi bi-gear-wide-connected" aria-hidden="true"></i>
                        <h3>Automação de processos</h3>
                        <p>Tarefas repetitivas e manuais viram fluxos automáticos, com menos erros e mais tempo
                            para o que importa.</p>
                    </article>
                    <article class="spec">
                        <i class="bi bi-bar-chart-line" aria-hidden="true"></i>
                        <h3>Dashboards e relatórios</h3>
                        <p>Indicadores em tempo real, reunidos em painéis claros, para decisões baseadas em dados
                            e não em suposições.</p>
                    </article>
                    <article class="spec">
                        <i class="bi bi-globe2" aria-hidden="true"></i>
                        <h3>Portais e plataformas</h3>
                        <p>Áreas do cliente, portais de autoatendimento, e-commerce e plataformas online feitas
                            para a sua necessidade.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- ===================== SEGMENTOS ===================== -->
        <section id="segmentos" class="section bg-surface">
            <div class="container">
                <div class="row align-items-center gy-5 gx-lg-5">
                    <div class="col-lg-5 reveal">
                        <span class="cota">Para cada segmento</span>
                        <h2 class="section-title">Cada negócio tem as suas regras. O seu software também deve ter</h2>
                        <p class="text-muted">Sistemas prontos obrigam você a adaptar a sua empresa a eles. Na
                            TechSolv fazemos o caminho inverso: entendemos o seu mercado, os seus processos e as
                            suas particularidades para construir uma solução que encaixa perfeitamente.</p>
                        <p class="text-muted mb-0">Atendemos empresas de pequeno, médio e grande porte, de qualquer
                            área de atuação.</p>
                    </div>
                    <div class="col-lg-7 reveal">
                        <ul class="segment-table list-unstyled">
                            <li><i class="bi bi-heart-pulse" aria-hidden="true"></i><strong>Saúde</strong><span>Clínicas, laboratórios e consultórios</span></li>
                            <li><i class="bi bi-shop" aria-hidden="true"></i><strong>Comércio e varejo</strong><span>Vendas, estoque e fidelização</span></li>
                            <li><i class="bi bi-buildings" aria-hidden="true"></i><strong>Indústria e logística</strong><span>Produção, rastreio e frota</span></li>
                            <li><i class="bi bi-mortarboard" aria-hidden="true"></i><strong>Educação</strong><span>Escolas, cursos e treinamentos</span></li>
                            <li><i class="bi bi-briefcase" aria-hidden="true"></i><strong>Serviços</strong><span>Escritórios, agendas e contratos</span></li>
                            <li><i class="bi bi-tree" aria-hidden="true"></i><strong>Agronegócio</strong><span>Gestão rural e de safras</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================== COMO TRABALHAMOS ===================== -->
        <section id="como-funciona" class="section">
            <div class="container">
                <div class="section-head split reveal">
                    <div>
                        <span class="cota">Como trabalhamos</span>
                        <h2 class="section-title">Da ideia ao sistema funcionando em 4 etapas</h2>
                    </div>
                    <p class="section-sub">Um processo transparente, em que você acompanha e valida cada entrega</p>
                </div>
                <ol class="ruler list-unstyled reveal">
                    <li>
                        <span class="ruler-mark">Etapa 1</span>
                        <h3>Diagnóstico</h3>
                        <p>Conversamos com você e sua equipe para entender o problema, os processos e os
                            objetivos.</p>
                    </li>
                    <li>
                        <span class="ruler-mark">Etapa 2</span>
                        <h3>Proposta e protótipo</h3>
                        <p>Apresentamos escopo, prazos, investimento e um protótipo para você visualizar a
                            solução.</p>
                    </li>
                    <li>
                        <span class="ruler-mark">Etapa 3</span>
                        <h3>Desenvolvimento</h3>
                        <p>Construímos em ciclos curtos, com entregas frequentes que você testa e aprova.</p>
                    </li>
                    <li>
                        <span class="ruler-mark">Etapa 4</span>
                        <h3>Implantação e suporte</h3>
                        <p>Colocamos no ar, treinamos sua equipe e seguimos ao seu lado com suporte e melhorias.</p>
                    </li>
                </ol>
            </div>
        </section>

        <!-- ===================== POR QUE SOB MEDIDA ===================== -->
        <section id="vantagens" class="section bg-surface">
            <div class="container">
                <div class="section-head split reveal">
                    <div>
                        <span class="cota">Por que sob medida</span>
                        <h2 class="section-title">O que muda quando o sistema é feito para a sua empresa</h2>
                    </div>
                    <p class="section-sub">Um software feito para a sua empresa trabalha a favor do seu crescimento</p>
                </div>
                <div class="row g-4 reveal">
                    <div class="col-md-4">
                        <article class="reason">
                            <i class="bi bi-bullseye" aria-hidden="true"></i>
                            <h3>Só o que você precisa</h3>
                            <p>Nada de pagar por funções que ninguém usa nem de improvisar soluções para o que falta.
                                Cada recurso tem um propósito.</p>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="reason">
                            <i class="bi bi-key" aria-hidden="true"></i>
                            <h3>Liberdade para evoluir</h3>
                            <p>Novas necessidades surgiram? O sistema acompanha, sem depender do roteiro de um
                                fornecedor de software pronto.</p>
                        </article>
                    </div>
                    <div class="col-md-4">
                        <article class="reason">
                            <i class="bi bi-shield-lock" aria-hidden="true"></i>
                            <h3>Segurança e confiabilidade</h3>
                            <p>Boas práticas de desenvolvimento, proteção de dados e atenção à LGPD em todas as
                                etapas do projeto.</p>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================== QUEM SOMOS ===================== -->
        <section id="sobre" class="section">
            <div class="container">
                <div class="row gy-5 gx-lg-5">
                    <div class="col-lg-6 reveal">
                        <span class="cota">Quem somos</span>
                        <h2 class="section-title">Uma equipe de Porto Velho que desenvolve software sob medida</h2>
                        <p class="text-muted">A TechSolv é uma empresa de desenvolvimento de software nascida em
                            <strong>Porto Velho, Rondônia</strong>, com um objetivo claro: criar soluções tecnológicas
                            sob medida que realmente resolvem problemas. Levamos inovação e eficiência para empresas
                            de pequeno, médio e grande porte, simplificando a gestão e otimizando processos complexos.</p>
                        <p class="text-muted mb-0">Nossa equipe une agilidade e paixão por desafios a um conhecimento
                            técnico profundo, desenvolvendo cada projeto com foco no usuário para que ele funcione
                            perfeitamente no mundo real.</p>
                    </div>
                    <div class="col-lg-6 reveal">
                        <ul class="values list-unstyled">
                            <li><i class="bi bi-lightbulb" aria-hidden="true"></i>
                                <div><h3>Inovação</h3><p>Soluções criativas para cada desafio</p></div></li>
                            <li><i class="bi bi-shield-check" aria-hidden="true"></i>
                                <div><h3>Confiança</h3><p>Sistemas estáveis e seguros</p></div></li>
                            <li><i class="bi bi-person-hearts" aria-hidden="true"></i>
                                <div><h3>Foco no cliente</h3><p>Sua satisfação é nossa prioridade</p></div></li>
                            <li><i class="bi bi-speedometer2" aria-hidden="true"></i>
                                <div><h3>Performance</h3><p>Sistemas rápidos e eficientes</p></div></li>
                            <li><i class="bi bi-people" aria-hidden="true"></i>
                                <div><h3>Colaboração</h3><p>Construímos junto com você</p></div></li>
                            <li><i class="bi bi-award" aria-hidden="true"></i>
                                <div><h3>Excelência</h3><p>Qualidade em tudo que fazemos</p></div></li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===================== CTA ===================== -->
        <section class="cta-band" aria-label="Chamada para ação">
            <div class="container">
                <div class="cta-inner reveal">
                    <div>
                        <h2>Tem um desafio que nenhum sistema pronto resolve?</h2>
                        <p class="mb-0">Conte para a gente. Avaliamos sua ideia e indicamos o melhor caminho, sem
                            compromisso.</p>
                    </div>
                    <a href="#contato" class="btn btn-accent btn-lg flex-shrink-0">Falar com a TechSolv</a>
                </div>
            </div>
        </section>

        <!-- ===================== CONTATO ===================== -->
        <section id="contato" class="section">
            <div class="container">
                <div class="contact-card reveal">
                    <div class="row g-0">
                        <div class="col-lg-5">
                            <div class="contact-info">
                                <h2>Fale com um especialista</h2>
                                <p class="contact-lead">Quer tirar uma ideia do papel ou resolver um gargalo da sua
                                    operação? Nossa equipe está pronta para entender o seu projeto.</p>
                                <ul class="list-unstyled contact-list mb-0">
                                    <li><i class="bi bi-envelope" aria-hidden="true"></i>
                                        <div><small>E-mail</small><a href="mailto:raphael.sant.emp@gmail.com">raphael.sant.emp@gmail.com</a></div>
                                    </li>
                                    <li><i class="bi bi-whatsapp" aria-hidden="true"></i>
                                        <div><small>Telefone e WhatsApp</small><a href="https://wa.me/5569993885148" target="_blank" rel="noopener" aria-label="WhatsApp (69) 99388-5148, abre em nova aba">(69) 99388-5148</a></div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="contact-form">
                                <span class="cota">Orçamento sem compromisso</span>
                                <h2>Conte sobre o seu projeto</h2>
                                <p class="text-muted mb-4">Preencha o formulário e entraremos em contato em até 24
                                    horas.</p>
                                <form action="processa_formulario.php" method="POST" class="needs-validation" novalidate>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input type="text" class="form-control" id="nome" name="nome"
                                                    placeholder="Nome completo" autocomplete="name" required>
                                                <label for="nome">Nome completo</label>
                                                <div class="invalid-feedback">Informe seu nome.</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-floating">
                                                <input type="email" class="form-control" id="email" name="email"
                                                    placeholder="voce@empresa.com" autocomplete="email" required>
                                                <label for="email">E-mail</label>
                                                <div class="invalid-feedback">Informe um e-mail válido.</div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-floating">
                                                <input type="text" class="form-control" id="empresa" name="empresa"
                                                    placeholder="Nome da empresa" autocomplete="organization" required>
                                                <label for="empresa">Nome da empresa</label>
                                                <div class="invalid-feedback">Informe o nome da empresa.</div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-floating">
                                                <textarea class="form-control form-textarea" id="mensagem" name="mensagem"
                                                    placeholder="Mensagem" required></textarea>
                                                <label for="mensagem">Descreva sua necessidade ou ideia</label>
                                                <div class="invalid-feedback">Escreva uma mensagem.</div>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <button type="submit" class="btn btn-accent btn-lg w-100">
                                                <span class="btn-label">Solicitar orçamento</span>
                                                <span class="btn-loading d-none" role="status"><span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>Enviando</span>
                                            </button>
                                            <p class="form-note"><i class="bi bi-lock" aria-hidden="true"></i> Seus dados
                                                são usados apenas para retornarmos o contato</p>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- ===================== RODAPÉ ===================== -->
    <footer class="site-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <a href="#inicio" class="d-inline-block mb-3" aria-label="TechSolv, início">
                        <img src="assets/img/logo-white.svg" alt="TechSolv" width="138" height="36">
                    </a>
                    <p class="footer-text">Desenvolvimento de software sob medida para cada empresa e cada desafio</p>
                    <!-- TODO: reativar com os links reais das redes sociais (href="#" levava ao topo da página)
                    <div class="social d-flex gap-2">
                        <a href="URL" aria-label="Facebook" target="_blank" rel="noopener"><i class="bi bi-facebook" aria-hidden="true"></i></a>
                        <a href="URL" aria-label="X (Twitter)" target="_blank" rel="noopener"><i class="bi bi-twitter-x" aria-hidden="true"></i></a>
                        <a href="URL" aria-label="LinkedIn" target="_blank" rel="noopener"><i class="bi bi-linkedin" aria-hidden="true"></i></a>
                        <a href="URL" aria-label="Instagram" target="_blank" rel="noopener"><i class="bi bi-instagram" aria-hidden="true"></i></a>
                    </div>
                    -->
                </div>
                <div class="col-6 col-lg-3">
                    <h2 class="footer-title">Navegação</h2>
                    <ul class="list-unstyled footer-links">
                        <li><a href="#servicos">Soluções</a></li>
                        <li><a href="#segmentos">Segmentos</a></li>
                        <li><a href="#como-funciona">Como trabalhamos</a></li>
                        <li><a href="#sobre">Quem somos</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-4">
                    <h2 class="footer-title">Contato</h2>
                    <ul class="list-unstyled footer-links">
                        <li><a href="mailto:raphael.sant.emp@gmail.com">raphael.sant.emp@gmail.com</a></li>
                        <li><a href="https://wa.me/5569993885148" target="_blank" rel="noopener">(69) 99388-5148</a></li>
                        <li><a href="#contato">Solicitar orçamento</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p class="mb-0">&copy; <?= date('Y') ?> TechSolv. Todos os direitos reservados.</p>
                <p class="mb-0">Feito em Porto Velho/RO</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js?v=<?= filemtime(__DIR__ . '/assets/js/main.js') ?>"></script>
</body>

</html>

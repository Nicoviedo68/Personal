<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Hoja de vida de Nicolas Cortes Oviedo - Especialista en Automatización de Procesos con IA">
    <meta name="theme-color" content="#0f172a">
    <title>Nicolas Cortes Oviedo | Especialista en Automatización de Procesos con IA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700;0,9..40,800;1,9..40,400&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --navy: #0f172a;
            --navy-mid: #1e3a5f;
            --accent: #2563eb;
            --accent-soft: #dbeafe;
            --accent-mid: #3b82f6;
            --bg: #f1f5f9;
            --card: #ffffff;
            --text: #0f172a;
            --muted: #475569;
            --border: #e2e8f0;
            --shadow: 0 1px 3px rgba(15, 23, 42, 0.06), 0 8px 24px rgba(15, 23, 42, 0.04);
            --shadow-sm: 0 1px 2px rgba(15, 23, 42, 0.05);
        }

        body {
            font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--bg);
            background-image:
                radial-gradient(ellipse 80% 50% at 50% -20%, rgba(37, 99, 235, 0.08), transparent),
                linear-gradient(180deg, #e8eef6 0%, var(--bg) 28%);
            color: var(--text);
            line-height: 1.55;
            font-size: 15px;
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
        }

        .toolbar {
            position: fixed;
            top: 14px;
            right: 14px;
            z-index: 100;
            display: flex;
            gap: 0.3rem;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 0.3rem;
            box-shadow: var(--shadow-sm);
        }

        .toolbar button {
            border: none;
            background: transparent;
            color: var(--muted);
            font-family: inherit;
            font-size: 0.78rem;
            font-weight: 650;
            letter-spacing: 0.02em;
            padding: 0.42rem 0.8rem;
            border-radius: 7px;
            cursor: pointer;
            transition: background 0.15s, color 0.15s;
        }

        .toolbar button.active,
        .toolbar button:hover {
            background: var(--navy);
            color: #fff;
        }

        .container {
            max-width: 860px;
            margin: 0 auto;
            padding: 1.75rem 1.25rem 3.5rem;
        }

        /* —— Header —— */
        .header {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 0;
            margin-bottom: 1.35rem;
            box-shadow: var(--shadow);
            overflow: hidden;
            position: relative;
        }

        .header-accent {
            height: 4px;
            background: var(--navy);
        }

        .header-body {
            display: grid;
            grid-template-columns: 240px 1fr;
            align-items: stretch;
            gap: 0;
            padding: 0;
        }

        .photo-wrap {
            min-height: 268px;
            background: #d7dee8;
            border-right: 1px solid var(--border);
            overflow: hidden;
        }

        .photo-wrap img {
            display: block;
            width: 100%;
            height: 100%;
            min-height: 268px;
            object-fit: cover;
            object-position: center 12%;
        }

        .header-info {
            min-width: 0;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 1.7rem 1.9rem 1.65rem;
        }

        .header h1 {
            font-family: 'DM Sans', sans-serif;
            font-size: 2.05rem;
            font-weight: 750;
            letter-spacing: -0.03em;
            line-height: 1.12;
            color: var(--navy);
            margin-bottom: 0.32rem;
        }

        .role-title {
            font-size: 0.98rem;
            font-weight: 600;
            color: var(--navy-mid);
            margin-bottom: 1.1rem;
            padding-bottom: 0.95rem;
            border-bottom: 1px solid var(--border);
        }

        .contact-list {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.62rem 1.15rem;
            font-size: 0.86rem;
            color: var(--muted);
        }

        .contact-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            min-width: 0;
            padding: 0;
            margin: 0;
            background: transparent;
            border: none;
            border-radius: 0;
            color: var(--text);
            text-decoration: none;
            font-weight: 500;
            line-height: 1.25;
        }

        .contact-chip span,
        .contact-chip {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .contact-chip:hover { color: var(--accent); }

        .contact-chip svg {
            width: 15px;
            height: 15px;
            flex-shrink: 0;
            color: var(--navy-mid);
        }

        .work-lead {
            color: var(--muted);
            font-size: 0.92rem;
            margin: -0.35rem 0 0.95rem;
        }

        .work-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 0.75rem;
        }

        .work-card {
            display: flex;
            flex-direction: column;
            gap: 0.45rem;
            min-height: 100%;
            padding: 0.95rem 0.95rem 0.85rem;
            border: 1px solid var(--border);
            border-radius: 12px;
            background: #f8fafc;
            text-decoration: none;
            color: inherit;
        }

        .work-card:hover { border-color: #93c5fd; background: #fff; }

        .work-card .net {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.92rem;
            font-weight: 750;
            color: var(--navy);
        }

        .work-card svg { width: 22px; height: 22px; flex-shrink: 0; }

        .work-card p {
            font-size: 0.82rem;
            line-height: 1.45;
            color: var(--muted);
            flex: 1;
        }

        .work-card .go {
            font-size: 0.78rem;
            font-weight: 750;
            color: var(--accent);
        }

        /* —— Sections —— */
        .section {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1.4rem 1.6rem;
            margin-bottom: 1.1rem;
            box-shadow: var(--shadow-sm);
        }

        .section h2 {
            font-size: 0.78rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--navy);
            display: flex;
            align-items: center;
            gap: 0.65rem;
            margin-bottom: 1.05rem;
            padding-bottom: 0.55rem;
            border-bottom: 2px solid var(--accent-soft);
        }

        .section h2::before {
            content: "";
            width: 4px;
            height: 1.05em;
            background: linear-gradient(180deg, var(--navy-mid), var(--accent));
            border-radius: 2px;
            flex-shrink: 0;
        }

        .about-text {
            color: var(--muted);
            font-size: 0.95rem;
            text-align: left;
            line-height: 1.65;
        }

        /* —— Jobs —— */
        .job { margin-bottom: 1.45rem; padding-bottom: 1.35rem; border-bottom: 1px solid var(--border); }
        .job:last-child { margin-bottom: 0; padding-bottom: 0; border-bottom: none; }

        .job-header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: baseline;
            gap: 0.25rem 1rem;
            margin-bottom: 0.12rem;
        }

        .job h3 {
            font-size: 1.08rem;
            font-weight: 750;
            color: var(--navy);
        }

        .job-date {
            font-size: 0.78rem;
            font-weight: 650;
            color: var(--accent);
            background: var(--accent-soft);
            padding: 0.2rem 0.6rem;
            border-radius: 6px;
            white-space: nowrap;
        }

        .job-role {
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--navy-mid);
            margin-bottom: 0.6rem;
        }

        .job ul { list-style: none; padding: 0; }

        .job li {
            position: relative;
            padding: 0.3rem 0 0.3rem 1.2rem;
            color: var(--muted);
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .job li::before {
            content: "";
            position: absolute;
            left: 0.15rem;
            top: 0.72em;
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--accent-mid);
            opacity: 0.85;
        }

        .clients {
            margin-top: 0.75rem;
            padding: 0.7rem 0.95rem;
            background: linear-gradient(135deg, #f8fafc 0%, var(--accent-soft) 100%);
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            font-size: 0.88rem;
            color: var(--text);
        }

        .clients strong { color: var(--navy-mid); }

        /* —— Skills —— */
        .skills-wrap {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
        }

        .skill {
            display: inline-block;
            padding: 0.32rem 0.78rem;
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--navy);
            transition: border-color 0.15s;
        }

        .skill:hover { border-color: var(--accent-mid); }

        /* —— Certs / Education / Languages —— */
        .item { margin-bottom: 0.9rem; }
        .item:last-child { margin-bottom: 0; }

        .item h3 {
            font-size: 0.98rem;
            font-weight: 700;
            color: var(--navy);
        }

        .item .sub {
            font-size: 0.88rem;
            color: var(--navy-mid);
            font-weight: 600;
        }

        .item .meta {
            font-size: 0.8rem;
            color: var(--accent);
            font-weight: 650;
            margin-top: 0.1rem;
        }

        .item .note {
            font-size: 0.85rem;
            color: var(--muted);
            margin-top: 0.2rem;
        }

        .cert-grid {
            display: grid;
            gap: 0.65rem;
        }

        .cert-card {
            padding: 0.75rem 0.95rem;
            background: #f8fafc;
            border: 1px solid var(--border);
            border-left: 3px solid var(--navy-mid);
            border-radius: 8px;
        }

        .cert-card h3 { font-size: 0.92rem; margin-bottom: 0.15rem; }
        .cert-card .meta { font-family: ui-monospace, monospace; font-size: 0.78rem; }

        .lang-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.6rem 0.85rem;
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 9px;
            margin-bottom: 0.4rem;
            font-size: 0.9rem;
        }

        .lang-row:last-child { margin-bottom: 0; }
        .lang-row .level {
            color: var(--navy-mid);
            font-weight: 650;
            font-size: 0.82rem;
            background: var(--accent-soft);
            padding: 0.15rem 0.55rem;
            border-radius: 5px;
        }

        .rights {
            margin-top: 1.6rem;
            padding-top: 1rem;
            border-top: 1px solid var(--border);
            text-align: center;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--muted);
            letter-spacing: 0.01em;
        }

        /* —— Print / ATS —— */
        @media print {
            .toolbar { display: none !important; }
            body {
                background: #fff !important;
                background-image: none !important;
                font-size: 11pt;
                color: #000;
            }
            .container { max-width: 100%; padding: 0; }
            .header, .section {
                border: none;
                border-radius: 0;
                box-shadow: none;
                padding: 0.5rem 0;
                margin-bottom: 0.45rem;
                page-break-inside: avoid;
                overflow: visible;
            }
            .header-accent { height: 3px; }
            .header-body { grid-template-columns: 132px 1fr; }
            .photo-wrap,
            .photo-wrap img { min-height: 148px; }
            .header-info { padding: 0.7rem 0.85rem; }
            .photo-wrap {
                box-shadow: none;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
            .header h1 { font-size: 20pt; }
            .section { padding: 0.4rem 0; }
            .section h2 { font-size: 10pt; border-bottom-color: #cbd5e1; }
            .skill, .brand-chip, .job-date, .lang-row .level, .cert-card, .clients {
                border: 1px solid #94a3b8;
                background: #fff;
                box-shadow: none;
            }
            .contact-chip {
                background: transparent;
                border: none;
                box-shadow: none;
            }
            .brand-row { border-top-color: #cbd5e1; }
            a { color: inherit; text-decoration: none; }
            .job { border-bottom-color: #e2e8f0; }
        }

        @media (max-width: 820px) {
            .header-body { grid-template-columns: 200px 1fr; }
            .photo-wrap,
            .photo-wrap img { min-height: 230px; }
            .header-info { padding: 1.35rem 1.25rem; }
            .header h1 { font-size: 1.7rem; }
            .contact-list { grid-template-columns: 1fr; }
        }

        @media (max-width: 640px) {
            .container { padding: 1rem 0.75rem 2.5rem; }
            .header-body { grid-template-columns: 1fr; }
            .photo-wrap { border-right: none; border-bottom: 1px solid var(--border); }
            .photo-wrap,
            .photo-wrap img { min-height: 220px; max-height: 240px; }
            .header-info { padding: 1.25rem 1.15rem 1.3rem; text-align: left; }
            .header h1 { font-size: 1.65rem; }
            .contact-list { grid-template-columns: 1fr; }
            .work-grid { grid-template-columns: 1fr; }
            .job-header { flex-direction: column; align-items: flex-start; }
            .toolbar { top: 8px; right: 8px; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <button type="button" class="active" id="lang-es" onclick="changeLanguage('es')">ES</button>
        <button type="button" id="lang-en" onclick="changeLanguage('en')">EN</button>
        <button type="button" onclick="window.print()" data-lang-es="Imprimir / PDF" data-lang-en="Print / PDF">Imprimir / PDF</button>
    </div>

    <div class="container">
        <header class="header">
            <div class="header-accent" aria-hidden="true"></div>
            <div class="header-body">
                <div class="photo-wrap">
                    <img src="foto-nicolas.jpg" alt="Nicolas Cortes Oviedo" width="240" height="268">
                </div>
                <div class="header-info">
                    <h1>Nicolas Cortes Oviedo</h1>
                    <p class="role-title" data-lang-es="Especialista en Automatización de Procesos con IA" data-lang-en="AI Process Automation Specialist">Especialista en Automatización de Procesos con IA</p>
                    <div class="contact-list">
                        <span class="contact-chip">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21s7-4.5 7-11a7 7 0 1 0-14 0c0 6.5 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
                            <span data-lang-es="Bogotá, Colombia" data-lang-en="Bogotá, Colombia">Bogotá, Colombia</span>
                        </span>
                        <a class="contact-chip" href="https://wa.me/573133202689" target="_blank" rel="noopener">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6 19.8 19.8 0 0 1-3.1-8.7A2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.3 1.8.6 2.6a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.5-1.1a2 2 0 0 1 2.1-.4c.8.3 1.7.5 2.6.6a2 2 0 0 1 1.7 2z"/></svg>
                            313 320 2689
                        </a>
                        <a class="contact-chip" href="mailto:cortesoviedo68@gmail.com">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 7L2 7"/></svg>
                            cortesoviedo68@gmail.com
                        </a>
                        <a class="contact-chip" href="https://www.linkedin.com/in/nicolas-cortes-oviedo/" target="_blank" rel="noopener">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6zM2 9h4v12H2zM4 2a2 2 0 1 1 0 4 2 2 0 0 1 0-4z"/></svg>
                            LinkedIn
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <section class="section">
            <h2 data-lang-es="Perfil profesional" data-lang-en="Professional profile">Perfil profesional</h2>
            <p class="about-text" data-lang-es="Profesional de tecnología con trayectoria en soporte TI, validación técnica y, hoy, automatización de procesos e inteligencia artificial aplicada. Diseño e implemento flujos en n8n, integraciones con APIs REST y webhooks, CRM/OCP, omnicanalidad (WhatsApp, Facebook e Instagram) y agentes de IA (conversacionales y de voz con Retell AI), desde el levantamiento de requisitos hasta producción, monitoreo y mejora continua. También desarrollo soluciones web (PHP, PYTHON, JS, HTML, CSS y SQL), realizo pruebas funcionales de flujos e integraciones, capacito equipos (curso interno de n8n) y acompaño clientes en mejoras y escalamientos. Mi experiencia abarca networking y operaciones, laboratorio de pruebas, soporte a usuarios y proyectos de automatización para consumo masivo, agroindustria y salud —incluyendo integración con IHCE (historia clínica electrónica gubernamental)— con clientes como Coca-Cola, Avicampo, CBC, Frayco (PRESTO) y Cardionet. Complemento el perfil técnico con certificaciones Oracle (Agentic AI, OCI AI y Fusion AI Agent Studio) y con creación de contenido digital bajo la marca Cortech (reels e imágenes en Instagram y Facebook) para comunicar soluciones tecnológicas de forma clara." data-lang-en="Technology professional with a background in IT support, technical validation and, today, process automation and applied artificial intelligence. I design and implement n8n workflows, REST API and webhook integrations, CRM/OCP, omnichannel (WhatsApp, Facebook and Instagram) and AI agents (conversational and voice with Retell AI), from requirements gathering through production, monitoring and continuous improvement. I also build web solutions (PHP, PYTHON, JS, HTML, CSS and SQL), run functional tests on flows and integrations, train teams (internal n8n course) and support clients on improvements and escalations. My experience covers networking and operations, a test lab, end-user support and automation projects for consumer goods, agribusiness and healthcare —including integration with IHCE (government electronic health records)— for clients such as Coca-Cola, Avicampo, CBC, Frayco (PRESTO) and Cardionet. I complement this technical profile with Oracle certifications (Agentic AI, OCI AI and Fusion AI Agent Studio) and with digital content under the Cortech brand (reels and images on Instagram and Facebook) to explain technology solutions clearly.">
                Profesional de tecnología con trayectoria en soporte TI, validación técnica y, hoy, automatización de procesos e inteligencia artificial aplicada. Diseño e implemento flujos en n8n, integraciones con APIs REST y webhooks, CRM/OCP, omnicanalidad (WhatsApp, Facebook e Instagram) y agentes de IA (conversacionales y de voz con Retell AI), desde el levantamiento de requisitos hasta producción, monitoreo y mejora continua. También desarrollo soluciones web (PHP, PYTHON, JS, HTML, CSS y SQL), realizo pruebas funcionales de flujos e integraciones, capacito equipos (curso interno de n8n) y acompaño clientes en mejoras y escalamientos. Mi experiencia abarca networking y operaciones, laboratorio de pruebas, soporte a usuarios y proyectos de automatización para consumo masivo, agroindustria y salud —incluyendo integración con IHCE (historia clínica electrónica gubernamental)— con clientes como Coca-Cola, Avicampo, CBC, Frayco (PRESTO) y Cardionet. Complemento el perfil técnico con certificaciones Oracle (Agentic AI, OCI AI y Fusion AI Agent Studio) y con creación de contenido digital bajo la marca Cortech (reels e imágenes en Instagram y Facebook) para comunicar soluciones tecnológicas de forma clara.
            </p>
        </section>

        <section class="section">
            <h2 data-lang-es="Experiencia laboral" data-lang-en="Work experience">Experiencia laboral</h2>

            <article class="job">
                <div class="job-header">
                    <h3>Asellerator Inc.</h3>
                    <span class="job-date" data-lang-es="01/12/2024 – actualidad" data-lang-en="12/01/2024 – present">01/12/2024 – actualidad</span>
                </div>
                <p class="job-role" data-lang-es="Especialista en Automatización de Procesos con IA" data-lang-en="AI Process Automation Specialist">Especialista en Automatización de Procesos con IA</p>
                <ul>
                    <li data-lang-es="Diseño e implementación de flujos de automatización con n8n, APIs REST y webhooks para procesos operativos y comerciales." data-lang-en="Design and implementation of automation flows with n8n, REST APIs and webhooks for operational and commercial processes.">Diseño e implementación de flujos de automatización con n8n, APIs REST y webhooks para procesos operativos y comerciales.</li>
                    <li data-lang-es="Configuración y operación de CRM/OCP y canales omnicanal (WhatsApp, Facebook e Instagram) integrados a procesos internos." data-lang-en="Configuration and operation of CRM/OCP and omnichannel (WhatsApp, Facebook and Instagram) integrated with internal processes.">Configuración y operación de CRM/OCP y canales omnicanal (WhatsApp, Facebook e Instagram) integrados a procesos internos.</li>
                    <li data-lang-es="Implementación de agentes de voz con Retell AI para automatizar atención y flujos conversacionales." data-lang-en="Implementation of Retell AI voice agents to automate support and conversational flows.">Implementación de agentes de voz con Retell AI para automatizar atención y flujos conversacionales.</li>
                    <li data-lang-es="Pruebas funcionales de flujos, APIs e integraciones; seguimiento de mejoras y escalamientos con clientes." data-lang-en="Functional testing of flows, APIs and integrations; follow-up on improvements and client escalations.">Pruebas funcionales de flujos, APIs e integraciones; seguimiento de mejoras y escalamientos con clientes.</li>
                    <li data-lang-es="Desarrollo y mantenimiento web con PHP, PYTHON, JS, HTML, CSS y SQL según necesidades del producto y del cliente." data-lang-en="Web development and maintenance with PHP, PYTHON, JS, HTML, CSS and SQL according to product and client needs.">Desarrollo y mantenimiento web con PHP, PYTHON, JS, HTML, CSS y SQL según necesidades del producto y del cliente.</li>
                    <li data-lang-es="Facilitación de curso interno de n8n para capacitar a colegas en automatización de procesos." data-lang-en="Delivery of an internal n8n course to train colleagues on process automation.">Facilitación de curso interno de n8n para capacitar a colegas en automatización de procesos.</li>
                    <li data-lang-es="Proyecto Cardionet (clínica de cardiología): agentes de IA en WhatsApp, Facebook e Instagram, CRM/OCP y web; integración con IHCE (sistema gubernamental de historia clínica electrónica)." data-lang-en="Cardionet project (cardiology clinic): AI agents on WhatsApp, Facebook and Instagram, CRM/OCP and web; integration with IHCE (government electronic health-record system).">Proyecto Cardionet (clínica de cardiología): agentes de IA en WhatsApp, Facebook e Instagram, CRM/OCP y web; integración con IHCE (sistema gubernamental de historia clínica electrónica).</li>
                </ul>
                <div class="clients">
                    <strong data-lang-es="Clientes:" data-lang-en="Clients:">Clientes:</strong>
                    <span> Coca-Cola, Avicampo, CBC, Frayco (PRESTO), Cardionet</span>
                </div>
            </article>

            <article class="job">
                <div class="job-header">
                    <h3>Document Colombia S.A.S.</h3>
                    <span class="job-date" data-lang-es="Octubre 2023 – Febrero 2024" data-lang-en="October 2023 – February 2024">Octubre 2023 – Febrero 2024</span>
                </div>
                <p class="job-role" data-lang-es="Soporte y validación técnica" data-lang-en="Technical support and validation">Soporte y validación técnica</p>
                <ul>
                    <li data-lang-es="Soporte y validación de hardware, software, sistemas operativos e impresoras (presencial, remoto y chat)." data-lang-en="Support and validation of hardware, software, operating systems and printers (on-site, remote and chat).">Soporte y validación de hardware, software, sistemas operativos e impresoras (presencial, remoto y chat).</li>
                    <li data-lang-es="Administración de laboratorio de pruebas y gestión de inventario / stock." data-lang-en="Test lab administration and inventory / stock management.">Administración de laboratorio de pruebas y gestión de inventario / stock.</li>
                    <li data-lang-es="Mantenimiento preventivo, correctivo y predictivo; asistencia técnica presencial y virtual." data-lang-en="Preventive, corrective and predictive maintenance; on-site and remote technical assistance.">Mantenimiento preventivo, correctivo y predictivo; asistencia técnica presencial y virtual.</li>
                </ul>
            </article>

            <article class="job">
                <div class="job-header">
                    <h3>Ingeniería Networking y Operaciones S.A.S.</h3>
                    <span class="job-date" data-lang-es="Febrero 2020 – Noviembre 2022" data-lang-en="February 2020 – November 2022">Febrero 2020 – Noviembre 2022</span>
                </div>
                <p class="job-role" data-lang-es="Soporte técnico TI" data-lang-en="IT technical support">Soporte técnico TI</p>
                <ul>
                    <li data-lang-es="Soporte técnico integral presencial y remoto en entornos Windows, Linux y macOS." data-lang-en="Full on-site and remote technical support across Windows, Linux and macOS.">Soporte técnico integral presencial y remoto en entornos Windows, Linux y macOS.</li>
                    <li data-lang-es="Mantenimiento de equipos; configuración básica de redes, routers y switches." data-lang-en="Equipment maintenance; basic configuration of networks, routers and switches.">Mantenimiento de equipos; configuración básica de redes, routers y switches.</li>
                    <li data-lang-es="Gestión de correo corporativo (Exchange, POP e IMAP) e inventarios TI." data-lang-en="Corporate email management (Exchange, POP and IMAP) and IT inventories.">Gestión de correo corporativo (Exchange, POP e IMAP) e inventarios TI.</li>
                    <li data-lang-es="Soporte a impresión y dispositivos móviles (Android / iOS)." data-lang-en="Printing and mobile device support (Android / iOS).">Soporte a impresión y dispositivos móviles (Android / iOS).</li>
                </ul>
            </article>
        </section>

        <section class="section">
            <h2 data-lang-es="Certificaciones" data-lang-en="Certifications">Certificaciones</h2>
            <div class="cert-grid">
                <div class="cert-card item">
                    <h3>Oracle — Agentic AI Foundations Associate</h3>
                    <p class="meta">1Z0-1157-26</p>
                </div>
                <div class="cert-card item">
                    <h3>Oracle — OCI AI Foundations Associate</h3>
                    <p class="meta">1Z0-1122-26</p>
                </div>
                <div class="cert-card item">
                    <h3>Oracle — Fusion AI Agent Studio Foundations Associate Rel 1</h3>
                    <p class="meta">1Z0-1145-1</p>
                </div>
            </div>
        </section>

        <section class="section">
            <h2 data-lang-es="Educación" data-lang-en="Education">Educación</h2>
            <div class="item">
                <h3>SENA</h3>
                <p class="sub" data-lang-es="Tecnología en Análisis y Desarrollo de Software (en curso)" data-lang-en="Technology in Software Analysis and Development (in progress)">Tecnología en Análisis y Desarrollo de Software (en curso)</p>
                <p class="meta" data-lang-es="Octubre 2024 – actualidad" data-lang-en="October 2024 – present">Octubre 2024 – actualidad</p>
            </div>
            <div class="item">
                <h3 data-lang-es="Formación en inglés" data-lang-en="English training">Formación en inglés</h3>
                <p class="note" data-lang-es="Universidad Distrital Francisco José de Caldas — Inglés I · SENA ENGLISH DOES WORK — Work I y II" data-lang-en="Universidad Distrital Francisco José de Caldas — English I · SENA ENGLISH DOES WORK — Work I and II">Universidad Distrital Francisco José de Caldas — Inglés I · SENA ENGLISH DOES WORK — Work I y II</p>
            </div>
        </section>

        <section class="section">
            <h2 data-lang-es="Habilidades" data-lang-en="Skills">Habilidades</h2>
            <div class="skills-wrap">
                <span class="skill" data-lang-es="Automatización de procesos" data-lang-en="Process automation">Automatización de procesos</span>
                <span class="skill">n8n</span>
                <span class="skill" data-lang-es="Agentes de IA" data-lang-en="AI agents">Agentes de IA</span>
                <span class="skill">Retell AI</span>
                <span class="skill">APIs REST</span>
                <span class="skill">Webhooks</span>
                <span class="skill">CRM / OCP</span>
                <span class="skill" data-lang-es="Omnicanalidad (WA / FB / IG)" data-lang-en="Omnichannel (WA / FB / IG)">Omnicanalidad (WA / FB / IG)</span>
                <span class="skill" data-lang-es="Prompt engineering básico" data-lang-en="Basic prompt engineering">Prompt engineering básico</span>
                <span class="skill">PHP</span>
                <span class="skill">PYTHON</span>
                <span class="skill">JS</span>
                <span class="skill">HTML</span>
                <span class="skill">CSS</span>
                <span class="skill">SQL</span>
                <span class="skill">JSON</span>
                <span class="skill" data-lang-es="Pruebas funcionales" data-lang-en="Functional testing">Pruebas funcionales</span>
                <span class="skill" data-lang-es="Soporte técnico" data-lang-en="Technical support">Soporte técnico</span>
                <span class="skill">Claude (asistente de desarrollo)</span>
            </div>
        </section>

        <section class="section">
            <h2 data-lang-es="Proyecto propio · Cortech" data-lang-en="Own project · Cortech">Proyecto propio · Cortech</h2>
            <p class="work-lead" data-lang-es="Cuentas que automatizo yo, para mostrar el trabajo en vivo: publicaciones, respuestas y mensajes conectados con n8n." data-lang-en="Accounts I automate myself, so the work is visible live: posts, replies and messages connected with n8n.">Cuentas que automatizo yo, para mostrar el trabajo en vivo: publicaciones, respuestas y mensajes conectados con n8n.</p>
            <div class="work-grid">
                <a class="work-card" href="https://www.instagram.com/cortech_col/" target="_blank" rel="noopener">
                    <span class="net">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><defs><linearGradient id="ig" x1="0%" y1="100%" x2="100%" y2="0%"><stop offset="0%" stop-color="#f9ce34"/><stop offset="40%" stop-color="#ee2a7b"/><stop offset="100%" stop-color="#6228d7"/></linearGradient></defs><path fill="url(#ig)" d="M7 3h10a4 4 0 0 1 4 4v10a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V7a4 4 0 0 1 4-4zm5 4.2A4.8 4.8 0 1 0 16.8 12 4.8 4.8 0 0 0 12 7.2zm6.1-.9a1.1 1.1 0 1 0 1.1 1.1 1.1 1.1 0 0 0-1.1-1.1zM12 9.1A2.9 2.9 0 1 1 9.1 12 2.9 2.9 0 0 1 12 9.1z"/></svg>
                        Instagram
                    </span>
                    <p data-lang-es="@cortech_col · publicaciones, Stories, comentarios y mensajes directos automatizados." data-lang-en="@cortech_col · automated posts, Stories, comments and direct messages.">@cortech_col · publicaciones, Stories, comentarios y mensajes directos automatizados.</p>
                    <span class="go" data-lang-es="Ver cuenta →" data-lang-en="View account →">Ver cuenta →</span>
                </a>
                <a class="work-card" href="https://www.facebook.com/Cortech0639/" target="_blank" rel="noopener">
                    <span class="net">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#1877F2" d="M14.5 21v-7h2.4l.4-2.8h-2.8V9.4c0-.8.2-1.4 1.4-1.4H17.4V5.5A18 18 0 0 0 15.3 5c-2.1 0-3.5 1.3-3.5 3.6v2.6H9.2V14h2.6v7z"/></svg>
                        Facebook
                    </span>
                    <p data-lang-es="Cortech · publicaciones, comentarios y Messenger automatizados y sincronizados con el CRM." data-lang-en="Cortech · automated posts, comments and Messenger, synced with the CRM.">Cortech · publicaciones, comentarios y Messenger automatizados y sincronizados con el CRM.</p>
                    <span class="go" data-lang-es="Ver página →" data-lang-en="View page →">Ver página →</span>
                </a>
                <a class="work-card" href="https://www.linkedin.com/in/nicolas-cortes-oviedo/" target="_blank" rel="noopener">
                    <span class="net">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#0A66C2" d="M5.7 8.7H2.9V21h2.8zM4.3 3C3.3 3 2.5 3.8 2.5 4.8S3.3 6.6 4.3 6.6 6.1 5.8 6.1 4.8 5.3 3 4.3 3zM21.1 21h-2.8v-6.2c0-1.5 0-3.4-2.1-3.4s-2.4 1.6-2.4 3.3V21H11V8.7h2.7v1.7h.1c.4-.7 1.3-1.5 2.7-1.5 2.9 0 3.4 1.9 3.4 4.4z"/></svg>
                        LinkedIn
                    </span>
                    <p data-lang-es="Perfil automatizado · contenido profesional publicado y gestionado con los mismos flujos." data-lang-en="Automated profile · professional content published and managed with the same flows.">Perfil automatizado · contenido profesional publicado y gestionado con los mismos flujos.</p>
                    <span class="go" data-lang-es="Ver perfil →" data-lang-en="View profile →">Ver perfil →</span>
                </a>
            </div>
        </section>

        <section class="section">
            <h2 data-lang-es="Idiomas" data-lang-en="Languages">Idiomas</h2>
            <div class="lang-row">
                <span><strong data-lang-es="Español" data-lang-en="Spanish">Español</strong></span>
                <span class="level" data-lang-es="Nativo" data-lang-en="Native">Nativo</span>
            </div>
            <div class="lang-row">
                <span><strong data-lang-es="Inglés" data-lang-en="English">Inglés</strong></span>
                <span class="level" data-lang-es="Intermedio" data-lang-en="Intermediate">Intermedio</span>
            </div>
        </section>

        <p class="rights" data-lang-es="Todos los derechos reservados · Nicolas Cortes Oviedo" data-lang-en="All rights reserved · Nicolas Cortes Oviedo">Todos los derechos reservados · Nicolas Cortes Oviedo</p>
    </div>

    <script>
        let currentLang = localStorage.getItem('preferredLang') || 'es';

        function changeLanguage(lang) {
            currentLang = lang;
            localStorage.setItem('preferredLang', lang);
            document.documentElement.lang = lang;

            document.title = lang === 'es'
                ? 'Nicolas Cortes Oviedo | Especialista en Automatización de Procesos con IA'
                : 'Nicolas Cortes Oviedo | AI Process Automation Specialist';

            const metaDesc = document.querySelector('meta[name="description"]');
            if (metaDesc) {
                metaDesc.content = lang === 'es'
                    ? 'Hoja de vida de Nicolas Cortes Oviedo - Especialista en Automatización de Procesos con IA'
                    : 'Resume of Nicolas Cortes Oviedo - AI Process Automation Specialist';
            }

            document.querySelectorAll('[data-lang-es], [data-lang-en]').forEach(function (el) {
                const text = el.getAttribute('data-lang-' + lang);
                if (text) {
                    if (el.tagName === 'A' || el.tagName === 'BUTTON') {
                        el.innerHTML = text;
                    } else {
                        el.textContent = text;
                    }
                }
            });

            document.getElementById('lang-es').classList.toggle('active', lang === 'es');
            document.getElementById('lang-en').classList.toggle('active', lang === 'en');
        }

        document.addEventListener('DOMContentLoaded', function () {
            changeLanguage(currentLang);
        });
    </script>
</body>
</html>

<!DOCTYPE html>
<html lang="pt-PT">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ClickSénior — Aprender o Digital Sem Medo</title>
  <style>
    :root {
      --bg-color: #f4f7f9;
      --surface-color: #ffffff;
      --text-color: #1a202c;
      --text-muted: #4a5568;
      --primary-color: #0b4f8a;
      --primary-hover: #083863;
      --secondary-color: #167c52;
      --secondary-hover: #0f593a;
      --danger-color: #b91c1c;
      --warning-bg: #fef3c7;
      --warning-border: #d97706;
      --border-color: #cbd5e1;
      --base-font-size: 19px;
      --radius: 14px;
    }

    body.high-contrast {
      --bg-color: #000000;
      --surface-color: #111111;
      --text-color: #ffffff;
      --text-muted: #e2e8f0;
      --primary-color: #ffdd00;
      --primary-hover: #ffe84d;
      --secondary-color: #00ff88;
      --secondary-hover: #4dffaa;
      --danger-color: #ff5555;
      --warning-bg: #222200;
      --warning-border: #ffdd00;
      --border-color: #ffffff;
    }

    body.high-contrast .btn-primary,
    body.high-contrast .btn-secondary,
    body.high-contrast .nav-btn.active,
    body.high-contrast .badge-primary {
      color: #000000 !important;
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
      background-color: var(--bg-color);
      color: var(--text-color);
      font-size: var(--base-font-size);
      line-height: 1.6;
      transition: background-color 0.2s, color 0.2s;
    }

    /* Barra de Acessibilidade */
    .a11y-bar {
      background-color: var(--primary-color);
      color: #ffffff;
      padding: 12px 20px;
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 12px;
      position: sticky;
      top: 0;
      z-index: 100;
      box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }

    body.high-contrast .a11y-bar {
      background-color: #1a1a1a;
      border-bottom: 2px solid #ffdd00;
    }

    .a11y-title {
      font-weight: 700;
      font-size: 0.95em;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .a11y-controls {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
    }

    .a11y-btn {
      background: #ffffff;
      color: #0b4f8a;
      border: 2px solid #ffffff;
      padding: 8px 14px;
      border-radius: 8px;
      font-weight: 700;
      font-size: 0.9em;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }

    .a11y-btn:hover, .a11y-btn.active {
      background: #e2e8f0;
    }

    body.high-contrast .a11y-btn {
      background: #000000;
      color: #ffdd00;
      border-color: #ffdd00;
    }

    /* Cabeçalho e Navegação */
    header {
      background-color: var(--surface-color);
      border-bottom: 2px solid var(--border-color);
      padding: 24px 20px;
      text-align: center;
    }

    .brand {
      font-size: 1.9em;
      font-weight: 800;
      color: var(--primary-color);
      margin-bottom: 6px;
    }

    .tagline {
      color: var(--text-muted);
      font-size: 1.05em;
      max-width: 700px;
      margin: 0 auto 20px auto;
    }

    nav {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 12px;
      max-width: 1100px;
      margin: 0 auto;
    }

    .nav-btn {
      background: var(--bg-color);
      color: var(--text-color);
      border: 2px solid var(--border-color);
      padding: 14px 20px;
      border-radius: var(--radius);
      font-size: 1em;
      font-weight: 700;
      cursor: pointer;
      transition: all 0.2s;
    }

    .nav-btn:hover {
      border-color: var(--primary-color);
    }

    .nav-btn.active {
      background: var(--primary-color);
      color: #ffffff;
      border-color: var(--primary-color);
    }

    /* Container Principal */
    main {
      max-width: 1050px;
      margin: 30px auto;
      padding: 0 20px 60px 20px;
    }

    .section {
      display: none;
    }

    .section.active {
      display: block;
    }

    .card {
      background: var(--surface-color);
      border: 2px solid var(--border-color);
      border-radius: var(--radius);
      padding: 28px;
      margin-bottom: 24px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.04);
    }

    h2 {
      font-size: 1.55em;
      color: var(--primary-color);
      margin-bottom: 14px;
    }

    h3 {
      font-size: 1.25em;
      margin-bottom: 10px;
    }

    .grid-cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(290px, 1fr));
      gap: 20px;
      margin-top: 20px;
    }

    .module-card {
      background: var(--surface-color);
      border: 2px solid var(--border-color);
      border-radius: var(--radius);
      padding: 24px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .module-icon {
      font-size: 2.4em;
      margin-bottom: 12px;
    }

    /* Botões */
    .btn {
      display: inline-block;
      padding: 15px 24px;
      border-radius: 10px;
      font-size: 1.05em;
      font-weight: 700;
      text-align: center;
      cursor: pointer;
      border: none;
      margin-top: 14px;
      width: 100%;
    }

    .btn-primary {
      background: var(--primary-color);
      color: #ffffff;
    }

    .btn-primary:hover {
      background: var(--primary-hover);
    }

    .btn-secondary {
      background: var(--secondary-color);
      color: #ffffff;
    }

    .btn-secondary:hover {
      background: var(--secondary-hover);
    }

    .btn-outline {
      background: transparent;
      color: var(--text-color);
      border: 2px solid var(--border-color);
    }

    .btn-outline:hover {
      border-color: var(--primary-color);
    }

    .btn-danger {
      background: var(--danger-color);
      color: #ffffff;
    }

    /* Formulários e Simuladores */
    .form-group {
      margin-bottom: 18px;
    }

    label {
      display: block;
      font-weight: 700;
      margin-bottom: 8px;
    }

    input, select {
      width: 100%;
      padding: 14px;
      font-size: 1.05em;
      border: 2px solid var(--border-color);
      border-radius: 10px;
      background: var(--bg-color);
      color: var(--text-color);
    }

    .helper-banner {
      background: var(--warning-bg);
      border-left: 6px solid var(--warning-border);
      padding: 16px 20px;
      border-radius: 8px;
      margin-bottom: 20px;
      font-weight: 600;
    }

    .success-box {
      background: #dcfce7;
      color: #14532d;
      border: 2px solid #16a34a;
      padding: 20px;
      border-radius: 12px;
      margin-top: 16px;
    }

    body.high-contrast .success-box {
      background: #002211;
      color: #00ff88;
      border-color: #00ff88;
    }

    /* Simulador Multibanco */
    .atm-screen {
      background: #0f2942;
      color: #ffffff;
      padding: 28px;
      border-radius: 16px;
      border: 4px solid #64748b;
    }

    .atm-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 14px;
      margin-top: 18px;
    }

    .atm-btn {
      background: #1e40af;
      color: #ffffff;
      border: 2px solid #93c5fd;
      padding: 18px;
      border-radius: 10px;
      font-size: 1.05em;
      font-weight: 700;
      cursor: pointer;
      text-align: left;
    }

    .atm-btn:hover {
      background: #2563eb;
    }

    /* Detetive de Burlas */
    .sms-box {
      background: var(--bg-color);
      border: 2px solid var(--border-color);
      border-radius: 14px;
      padding: 22px;
      margin: 18px 0;
    }

    .sms-sender {
      font-weight: 800;
      color: var(--primary-color);
      margin-bottom: 8px;
      font-size: 1.1em;
    }

    .choice-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
      margin-top: 16px;
    }

    /* Guias Passo a Passo */
    .step-item {
      display: flex;
      gap: 16px;
      align-items: flex-start;
      padding: 16px 0;
      border-bottom: 1px solid var(--border-color);
    }

    .step-num {
      background: var(--primary-color);
      color: #ffffff;
      min-width: 40px;
      height: 40px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      font-size: 1.1em;
    }

    body.high-contrast .step-num {
      color: #000000;
    }

    .badge-primary {
      display: inline-block;
      background: var(--primary-color);
      color: #ffffff;
      padding: 4px 12px;
      border-radius: 20px;
      font-size: 0.85em;
      font-weight: 700;
      margin-bottom: 10px;
    }

    footer {
      text-align: center;
      padding: 24px;
      border-top: 2px solid var(--border-color);
      background: var(--surface-color);
      color: var(--text-muted);
      font-size: 0.95em;
    }

    @media (max-width: 650px) {
      .atm-grid, .choice-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>
<body>

  <!-- Barra de Acessibilidade -->
  <div class="a11y-bar" role="region" aria-label="Opções de Acessibilidade">
    <div class="a11y-title">♿ Ajuda Visual e Áudio:</div>
    <div class="a11y-controls">
      <button class="a11y-btn" onclick="setFontSize(19)">A Normal</button>
      <button class="a11y-btn" onclick="setFontSize(22)">A+ Grande</button>
      <button class="a11y-btn" onclick="setFontSize(26)">A++ Muito Grande</button>
      <button class="a11y-btn" id="contrastBtn" onclick="toggleContrast()">🌓 Alto Contraste</button>
      <button class="a11y-btn" onclick="readCurrentSection()">🔊 Ouvir Página</button>
      <button class="a11y-btn" onclick="stopSpeech()">⏹️ Parar Áudio</button>
    </div>
  </div>

  <!-- Cabeçalho -->
  <header>
    <div class="brand">ClickSénior</div>
    <p class="tagline">Aprenda a usar o telemóvel, o SNS 24 e o Multibanco com calma, passo a passo e sem medo de estragar nada.</p>
    <nav aria-label="Menu Principal">
      <button class="nav-btn active" onclick="showSection('inicio', this)">🏠 Início</button>
      <button class="nav-btn" onclick="showSection('sns', this)">🏥 Treinar SNS 24</button>
      <button class="nav-btn" onclick="showSection('banco', this)">💳 Treinar Multibanco</button>
      <button class="nav-btn" onclick="showSection('burlas', this)">🛡️ Detetive de Burlas</button>
      <button class="nav-btn" onclick="showSection('guias', this)">📖 Guias Simples</button>
      <button class="nav-btn" onclick="showSection('projeto', this)">🌍 Sobre o Projeto</button>
    </nav>
  </header>

  <main>
    <!-- SECÇÃO 1: INÍCIO -->
    <section id="inicio" class="section active">
      <div class="card">
        <h2>Bem-vindo(a) ao ClickSénior!</h2>
        <p>Este espaço é um <strong>ambiente de treino 100% seguro</strong>. Aqui pode clicar em qualquer botão sem receio: não gasta dinheiro real, não marca consultas verdadeiras e não apaga nada no seu telemóvel.</p>
        <div class="helper-banner" style="margin-top: 16px;">
          💡 Dica: Se as letras estiverem pequenas, clique em <strong>"A+ Grande"</strong> ou <strong>"🔊 Ouvir Página"</strong> na barra azul lá em cima.
        </div>
      </div>

      <div class="grid-cards">
        <div class="module-card">
          <div>
            <div class="module-icon">🏥</div>
            <h3>1. Marcar Consulta no SNS 24</h3>
            <p>Pratique como pedir uma consulta no Centro de Saúde e ver as suas receitas médicas sem sair de casa.</p>
          </div>
          <button class="btn btn-primary" onclick="navTo('sns')">Começar Treino SNS 24</button>
        </div>

        <div class="module-card">
          <div>
            <div class="module-icon">💳</div>
            <h3>2. Usar o Multibanco / Homebanking</h3>
            <p>Aprenda a ver o seu saldo e a pagar uma conta da luz ou da água através de Entidade e Referência.</p>
          </div>
          <button class="btn btn-primary" onclick="navTo('banco')">Começar Treino Banco</button>
        </div>

        <div class="module-card">
          <div>
            <div class="module-icon">🛡️</div>
            <h3>3. Identificar Burlas e Mensagens Falsas</h3>
            <p>Teste os seus conhecimentos com exemplos reais de SMS dos CTT, MB WAY e Finanças para proteger as suas poupanças.</p>
          </div>
          <button class="btn btn-secondary" onclick="navTo('burlas')">Jogar Detetive de Burlas</button>
        </div>

        <div class="module-card">
          <div>
            <div class="module-icon">📖</div>
            <h3>4. Guias Passo a Passo</h3>
            <p>Instruções claras com letras grandes para fazer videochamadas no WhatsApp e criar palavras-passe seguras.</p>
          </div>
          <button class="btn btn-outline" onclick="navTo('guias')">Ler Guias Práticos</button>
        </div>
      </div>
    </section>

    <!-- SECÇÃO 2: SIMULADOR SNS 24 -->
    <section id="sns" class="section">
      <div class="card">
        <span class="badge-primary">Simulador Prático — Saúde</span>
        <h2>🏥 Treinar o Portal SNS 24</h2>
        <div class="helper-banner" id="snsGuideText">
          👉 <strong>Passo 1:</strong> Preencha o seu Número de Utente fictício abaixo (pode usar o número de exemplo <code>123456789</code>) e clique em "Entrar no Portal".
        </div>

        <div id="snsStep1">
          <div class="form-group">
            <label for="utenteNum">Número de Utente de Saúde (9 dígitos):</label>
            <input type="text" id="utenteNum" value="123456789" maxlength="9" placeholder="Ex: 123456789">
          </div>
          <div class="form-group">
            <label for="utenteNasc">Data de Nascimento:</label>
            <input type="date" id="utenteNasc" value="1952-05-14">
          </div>
          <button class="btn btn-primary" onclick="snsNext(2)">Entrar no Portal SNS 24 ➡️</button>
        </div>

        <div id="snsStep2" style="display:none;">
          <h3>O que deseja fazer hoje?</h3>
          <div class="grid-cards">
            <div class="module-card">
              <h3>📅 Marcar Consulta</h3>
              <p>Agendar consulta com o seu Médico de Família.</p>
              <button class="btn btn-primary" onclick="snsNext(3)">Escolher Marcar Consulta</button>
            </div>
            <div class="module-card">
              <h3>💊 Ver Receitas Médicas</h3>
              <p>Consultar os códigos das receitas para levar à farmácia.</p>
              <button class="btn btn-secondary" onclick="snsShowReceitas()">Ver as Minhas Receitas</button>
            </div>
          </div>
          <button class="btn btn-outline" onclick="snsNext(1)">⬅️ Voltar ao Início</button>
        </div>

        <div id="snsStep3" style="display:none;">
          <h3>Agendar Consulta Médica</h3>
          <div class="form-group">
            <label for="snsTipo">Tipo de Consulta:</label>
            <select id="snsTipo">
              <option>Consulta de Medicina Geral e Familiar (Médico de Família)</option>
              <option>Consulta de Enfermagem / Tensão Arterial</option>
              <option>Renovação de Medicação Crónica</option>
            </select>
          </div>
          <div class="form-group">
            <label for="snsData">Escolha o Dia Pretendido:</label>
            <input type="date" id="snsData" value="2026-12-18">
          </div>
          <button class="btn btn-secondary" onclick="snsConfirm()">✅ Confirmar Marcação da Consulta</button>
          <button class="btn btn-outline" onclick="snsNext(2)">⬅️ Voltar Atrás</button>
        </div>

        <div id="snsResult" style="display:none;"></div>
      </div>
    </section>

    <!-- SECÇÃO 3: SIMULADOR MULTIBANCO -->
    <section id="banco" class="section">
      <div class="card">
        <span class="badge-primary">Simulador Prático — Finanças</span>
        <h2>💳 Treinar o Multibanco / Homebanking</h2>
        <div class="helper-banner" id="atmGuide">
          👉 <strong>Instrução:</strong> Este é um ecrã de treino. Clique numa das opções azuis dentro da caixa escura para praticar.
        </div>

        <div class="atm-screen">
          <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #475569; padding-bottom:12px;">
            <strong>BANCO SEGURO — TREINO</strong>
            <span>Saldo Fictício: <strong id="atmBalance">1.250,00 €</strong></span>
          </div>

          <div id="atmMenu">
            <p style="margin-top:16px; font-size:1.1em;">Selecione a operação pretendida:</p>
            <div class="atm-grid">
              <button class="atm-btn" onclick="atmAction('saldo')">💰 1. Consultar Saldo e Movimentos</button>
              <button class="atm-btn" onclick="atmAction('pagar')">📄 2. Pagamento de Serviços (Luz/Água)</button>
              <button class="atm-btn" onclick="atmAction('telemovel')">📱 3. Carregar Telemóvel</button>
              <button class="atm-btn" onclick="atmReset()">🔄 4. Reiniciar Simulador</button>
            </div>
          </div>

          <div id="atmSaldoView" style="display:none; margin-top:18px;">
            <h3>Últimos Movimentos da Conta</h3>
            <ul style="list-style:none; margin:14px 0; line-height:2;">
              <li>✅ + 840,00 € — Pensão / Reforma</li>
              <li>➖ - 42,50 € — Eletricidade (EDP)</li>
              <li>➖ - 18,90 € — Farmácia Central</li>
            </ul>
            <button class="btn btn-outline" style="color:#fff; border-color:#fff;" onclick="atmBack()">⬅️ Voltar ao Menu do Banco</button>
          </div>

          <div id="atmPagarView" style="display:none; margin-top:18px;">
            <h3>Pagamento de Serviços (Entidade e Referência)</h3>
            <p style="font-size:0.95em; color:#cbd5e1; margin-bottom:12px;">Estes dados vêm escritos na fatura em papel da água, luz ou telefone.</p>
            <div class="form-group">
              <label style="color:#fff;">Entidade (5 dígitos):</label>
              <input type="text" id="payEntidade" value="20145" maxlength="5">
            </div>
            <div class="form-group">
              <label style="color:#fff;">Referência (9 dígitos):</label>
              <input type="text" id="payRef" value="987 654 321" maxlength="11">
            </div>
            <div class="form-group">
              <label style="color:#fff;">Valor a Pagar (€):</label>
              <input type="number" id="payValor" value="35.00">
            </div>
            <button class="btn btn-secondary" onclick="atmConfirmPay()">✅ Confirmar Pagamento de Treino</button>
            <button class="btn btn-outline" style="color:#fff; border-color:#fff;" onclick="atmBack()">⬅️ Cancelar e Voltar</button>
          </div>
        </div>

        <div id="atmFeedback" style="display:none;"></div>
      </div>
    </section>

    <!-- SECÇÃO 4: DETETIVE DE BURLAS -->
    <section id="burlas" class="section">
      <div class="card">
        <span class="badge-primary">Cibersegurança na Prática</span>
        <h2>🛡️ Detetive de Burlas: É Verdadeiro ou é Burla?</h2>
        <p>Leia com atenção a mensagem abaixo e decida se deve confiar ou apagar. Pontuação atual: <strong id="quizScore">0</strong> de <strong id="quizTotal">5</strong>.</p>

        <div class="sms-box" id="quizBox">
          <div class="sms-sender" id="quizSender">Remetente: CTT-AVISO</div>
          <p id="quizMessage" style="font-size:1.15em;">"CTT: A sua encomenda encontra-se retida na alfândega. Pague 2,99€ de taxa urgente em http://ctt-entrega-rapida.xyz para não ser devolvida."</p>
        </div>

        <div class="choice-grid" id="quizChoices">
          <button class="btn btn-danger" onclick="answerQuiz(true)">🚨 É BURLA! (Apagar e Não Clicar)</button>
          <button class="btn btn-secondary" onclick="answerQuiz(false)">✅ É VERDADEIRO (Clicar no Link)</button>
        </div>

        <div id="quizExplanation" style="display:none; margin-top:18px;"></div>
        <button class="btn btn-primary" id="nextQuizBtn" style="display:none;" onclick="nextQuiz()">Próximo Exemplo ➡️</button>
      </div>
    </section>

    <!-- SECÇÃO 5: GUIAS PASSO A PASSO -->
    <section id="guias" class="section">
      <div class="card">
        <h2>📖 Guias Simples para o Dia a Dia</h2>
        <p>Escolha um tema para ler as instruções passo a passo com toda a calma:</p>

        <div style="margin-top:24px;">
          <h3>📱 Como fazer uma Videochamada no WhatsApp</h3>
          <div class="step-item">
            <div class="step-num">1</div>
            <div><strong>Abra o WhatsApp:</strong> Toque no ícone verde com um telefone branco no ecrã do seu telemóvel.</div>
          </div>
          <div class="step-item">
            <div class="step-num">2</div>
            <div><strong>Escolha o familiar ou amigo:</strong> Toque no nome da pessoa com quem quer falar (por exemplo, filho ou neto).</div>
          </div>
          <div class="step-item">
            <div class="step-num">3</div>
            <div><strong>Toque na câmara de filmar:</strong> No canto superior direito, toque no desenho de uma câmara de vídeo.</div>
          </div>
          <div class="step-item">
            <div class="step-num">4</div>
            <div><strong>Aguarde que atendam:</strong> Segure o telemóvel à frente do rosto para a outra pessoa o(a) ver bem. Para desligar, toque no botão vermelho.</div>
          </div>
        </div>

        <div style="margin-top:32px;">
          <h3>🔑 Regras de Ouro para Palavras-Passe Seguras</h3>
          <div class="step-item">
            <div class="step-num">1</div>
            <div><strong>Nunca use datas de nascimento ou "123456":</strong> São muito fáceis de adivinhar por estranhos.</div>
          </div>
          <div class="step-item">
            <div class="step-num">2</div>
            <div><strong>Misture uma palavra com um número:</strong> Por exemplo, o nome da sua terra e um ano especial (ex.: <code>Cantanhede#2026</code>).</div>
          </div>
          <div class="step-item">
            <div class="step-num">3</div>
            <div><strong>Nunca partilhe códigos por telefone:</strong> Nem o banco, nem os CTT, nem a Segurança Social pedem os seus códigos secretos por chamada ou SMS.</div>
          </div>
        </div>
      </div>
    </section>

    <!-- SECÇÃO 6: SOBRE O PROJETO (CIDADANIA) -->
    <section id="projeto" class="section">
      <div class="card">
        <span class="badge-primary">Cidadania e Desenvolvimento</span>
        <h2>🌍 Sobre o Projeto ClickSénior</h2>
        <p>Este protótipo foi desenvolvido no âmbito da disciplina de <strong>Cidadania e Desenvolvimento</strong> para combater a exclusão digital da população sénior.</p>
        
        <h3 style="margin-top:20px;">Objetivos da Plataforma:</h3>
        <ul style="margin-left:24px; line-height:1.8;">
          <li><strong>Promover a Autonomia:</strong> Capacitar os idosos para acederem a serviços essenciais (Saúde, Banco, Comunicação) sem dependência constante de terceiros.</li>
          <li><strong>Prevenir Burlas Online:</strong> Educar para a cibersegurança e identificação de esquemas de <em>phishing</em>.</li>
          <li><strong>Direitos Humanos e ODS:</strong> Alinhado com o <strong>ODS 4</strong> (Educação de Qualidade ao longo da vida) e o <strong>ODS 10</strong> (Redução das Desigualdades).</li>
        </ul>

        <div class="helper-banner" style="margin-top:20px;">
          <strong>Autoria:</strong> Mariana Gonçalves — Projeto Individual de Investigação e Empreendedorismo Social.
        </div>
      </div>
    </section>
  </main>

  <footer>
    ClickSénior — Plataforma Educativa de Inclusão Digital Sénior | Projeto de Cidadania e Desenvolvimento
  </footer>

  <script>
    // --- ACESSIBILIDADE ---
    function setFontSize(px) {
      document.documentElement.style.setProperty('--base-font-size', px + 'px');
    }

    function toggleContrast() {
      document.body.classList.toggle('high-contrast');
      const btn = document.getElementById('contrastBtn');
      btn.classList.toggle('active');
    }

    function readCurrentSection() {
      stopSpeech();
      const activeSection = document.querySelector('.section.active');
      if (!activeSection) return;
      const text = activeSection.innerText;
      const utterance = new SpeechSynthesisUtterance(text);
      utterance.lang = 'pt-PT';
      utterance.rate = 0.92;
      window.speechSynthesis.speak(utterance);
    }

    function stopSpeech() {
      if ('speechSynthesis' in window) {
        window.speechSynthesis.cancel();
      }
    }

    // --- NAVEGAÇÃO ---
    function showSection(id, btnElement) {
      stopSpeech();
      document.querySelectorAll('.section').forEach(sec => sec.classList.remove('active'));
      document.getElementById(id).classList.add('active');

      document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active'));
      if (btnElement) {
        btnElement.classList.add('active');
      }
      window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function navTo(id) {
      const buttons = document.querySelectorAll('.nav-btn');
      const map = { inicio: 0, sns: 1, banco: 2, burlas: 3, guias: 4, projeto: 5 };
      showSection(id, buttons[map[id]]);
    }

    // --- SIMULADOR SNS 24 ---
    function snsNext(step) {
      document.getElementById('snsStep1').style.display = step === 1 ? 'block' : 'none';
      document.getElementById('snsStep2').style.display = step === 2 ? 'block' : 'none';
      document.getElementById('snsStep3').style.display = step === 3 ? 'block' : 'none';
      document.getElementById('snsResult').style.display = 'none';

      const guide = document.getElementById('snsGuideText');
      if (step === 1) {
        guide.innerHTML = '👉 <strong>Passo 1:</strong> Preencha o seu Número de Utente fictício abaixo e clique em "Entrar no Portal".';
      } else if (step === 2) {
        guide.innerHTML = '👉 <strong>Passo 2:</strong> Muito bem! Agora escolha se quer marcar uma consulta ou ver as suas receitas.';
      } else if (step === 3) {
        guide.innerHTML = '👉 <strong>Passo 3:</strong> Escolha o tipo de consulta, a data e clique no botão verde para confirmar.';
      }
    }

    function snsConfirm() {
      const tipo = document.getElementById('snsTipo').value;
      const data = document.getElementById('snsData').value;
      document.getElementById('snsStep3').style.display = 'none';
      const res = document.getElementById('snsResult');
      res.style.display = 'block';
      res.innerHTML = `
        <div class="success-box">
          <h3>✅ Parabéns! Treino Concluído com Sucesso!</h3>
          <p>Simulou a marcação de: <strong>${tipo}</strong> para o dia <strong>${data}</strong>.</p>
          <p style="margin-top:8px;">Num caso real, receberia agora um SMS no seu telemóvel a confirmar a hora da consulta.</p>
          <button class="btn btn-primary" onclick="snsNext(1)">Treinar Novamente</button>
        </div>
      `;
    }

    function snsShowReceitas() {
      document.getElementById('snsStep2').style.display = 'none';
      const res = document.getElementById('snsResult');
      res.style.display = 'block';
      res.innerHTML = `
        <div class="success-box">
          <h3>💊 As Suas Receitas Eletrónicas (Exemplo)</h3>
          <p><strong>Receita N.º 449201883:</strong> Comprimidos para a Tensão Arterial (1 embalagem disponível).</p>
          <p style="margin-top:8px;"><strong>Código de Acesso:</strong> 8492 | <strong>Código de Direito de Opção:</strong> 1930</p>
          <p style="margin-top:8px;">Basta mostrar estes números na farmácia!</p>
          <button class="btn btn-primary" onclick="snsNext(2)">Voltar às Opções</button>
        </div>
      `;
    }

    // --- SIMULADOR MULTIBANCO ---
    let currentBalance = 1250.00;

    function updateBalanceDisplay() {
      document.getElementById('atmBalance').innerText = currentBalance.toLocaleString('pt-PT', { minimumFractionDigits: 2 }) + ' €';
    }

    function atmAction(type) {
      document.getElementById('atmMenu').style.display = 'none';
      document.getElementById('atmFeedback').style.display = 'none';
      if (type === 'saldo') {
        document.getElementById('atmSaldoView').style.display = 'block';
      } else if (type === 'pagar') {
        document.getElementById('atmPagarView').style.display = 'block';
      } else if (type === 'telemovel') {
        const fb = document.getElementById('atmFeedback');
        fb.style.display = 'block';
        fb.innerHTML = `
          <div class="success-box">
            <h3>📱 Carregamento de Telemóvel (Simulação)</h3>
            <p>Para carregar o telemóvel, basta escolher a operadora (MEO, Vodafone ou NOS), escrever o seu número de 9 dígitos e escolher o valor (ex: 10 €).</p>
            <button class="btn btn-primary" onclick="atmBack()">Voltar ao Menu</button>
          </div>
        `;
        document.getElementById('atmMenu').style.display = 'block';
      }
    }

    function atmBack() {
      document.getElementById('atmSaldoView').style.display = 'none';
      document.getElementById('atmPagarView').style.display = 'none';
      document.getElementById('atmMenu').style.display = 'block';
    }

    function atmConfirmPay() {
      const val = parseFloat(document.getElementById('payValor').value) || 0;
      const ent = document.getElementById('payEntidade').value;
      const ref = document.getElementById('payRef').value;
      currentBalance = Math.max(0, currentBalance - val);
      updateBalanceDisplay();
      atmBack();

      const fb = document.getElementById('atmFeedback');
      fb.style.display = 'block';
      fb.innerHTML = `
        <div class="success-box">
          <h3>✅ Pagamento Simulado com Sucesso!</h3>
          <p>Pagou <strong>${val.toFixed(2)} €</strong> à Entidade <strong>${ent}</strong> (Ref: ${ref}).</p>
          <p>O seu saldo fictício foi atualizado para <strong>${currentBalance.toLocaleString('pt-PT', { minimumFractionDigits: 2 })} €</strong>.</p>
        </div>
      `;
    }

    function atmReset() {
      currentBalance = 1250.00;
      updateBalanceDisplay();
      document.getElementById('atmFeedback').style.display = 'none';
      atmBack();
    }

    // --- DETETIVE DE BURLAS ---
    const quizData = [
      {
        sender: "Remetente: CTT-AVISO",
        msg: "CTT: A sua encomenda encontra-se retida na alfândega. Pague 2,99€ de taxa urgente em http://ctt-entrega-rapida.xyz para não ser devolvida.",
        isScam: true,
        reason: "É BURLA! Os CTT nunca pedem pagamentos através de links estranhos terminados em '.xyz'. Além disso, se não encomendou nada, desconfie logo."
      },
      {
        sender: "Remetente: SNS 24",
        msg: "SNS 24: Lembramos a sua consulta de Medicina Geral e Familiar amanhã às 10:30 no Centro de Saúde. Não responda a este SMS.",
        isScam: false,
        reason: "É VERDADEIRO! Este é um SMS informativo normal do Serviço Nacional de Saúde: não pede dinheiro, não pede códigos secretos e não tem links suspeitos."
      },
      {
        sender: "Chamada / Mensagem de Número Desconhecido",
        msg: "Olá Mãe/Pai, o meu telemóvel caiu à água e avariou. Este é o meu número novo. Preciso que me faças uma transferência MB WAY urgente de 450€.",
        isScam: true,
        reason: "É BURLA! Esta é a conhecida burla do 'Olá Pai, Olá Mãe'. Nunca transfira dinheiro sem ligar primeiro para o número antigo do seu familiar para confirmar."
      },
      {
        sender: "Remetente: Autoridade Tributária (Finanças)",
        msg: "AT: Tem direito a um reembolso de IRS de 380,00€. Introduza os dados do seu cartão multibanco aqui para receber o dinheiro hoje.",
        isScam: true,
        reason: "É BURLA! As Finanças nunca pedem o número do cartão multibanco nem códigos secretos por SMS ou e-mail."
      },
      {
        sender: "Remetente: Farmácia Central",
        msg: "A sua medicação encomendada já chegou à Farmácia Central. Pode levantar quando desejar. Obrigado.",
        isScam: false,
        reason: "É VERDADEIRO! É apenas um aviso simples da farmácia local onde fez o pedido, sem pedir dados pessoais ou pagamentos online."
      }
    ];

    let quizIndex = 0;
    let score = 0;

    function loadQuiz() {
      const q = quizData[quizIndex];
      document.getElementById('quizSender').innerText = q.sender;
      document.getElementById('quizMessage').innerText = '"' + q.msg + '"';
      document.getElementById('quizExplanation').style.display = 'none';
      document.getElementById('nextQuizBtn').style.display = 'none';
      document.getElementById('quizChoices').style.display = 'grid';
    }

    function answerQuiz(userSaysScam) {
      const q = quizData[quizIndex];
      const correct = userSaysScam === q.isScam;
      if (correct) score++;
      document.getElementById('quizScore').innerText = score;
      document.getElementById('quizChoices').style.display = 'none';

      const exp = document.getElementById('quizExplanation');
      exp.style.display = 'block';
      exp.innerHTML = `
        <div class="${correct ? 'success-box' : 'helper-banner'}">
          <h3>${correct ? '🎉 Acertou!' : '⚠️ Atenção a este detalhe:'}</h3>
          <p>${q.reason}</p>
        </div>
      `;

      const nextBtn = document.getElementById('nextQuizBtn');
      nextBtn.style.display = 'block';
      nextBtn.innerText = quizIndex < quizData.length - 1 ? 'Próximo Exemplo ➡️' : '🔄 Recomeçar Teste de Burlas';
    }

    function nextQuiz() {
      quizIndex++;
      if (quizIndex >= quizData.length) {
        quizIndex = 0;
        score = 0;
        document.getElementById('quizScore').innerText = score;
      }
      loadQuiz();
    }

    loadQuiz();
  </script>
</body>
</html>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Plume · Conexão</title>
  <style>
    :root {
      --bg: #0f1114;
      --surface: rgba(255,255,255,0.94);
      --text: #111827;
      --muted: #6b7280;
      --accent: #94b9e5;
      --accent-dark: #6082b6;
      font-family: 'Inter', 'Segoe UI', sans-serif;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: radial-gradient(circle at top, rgba(148,185,229,0.18), transparent 30%),
                  linear-gradient(180deg, #121418 0%, #090b0f 100%);
      color: #fff;
    }
    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background-image: url('https://images.unsplash.com/photo-1495121605193-b116b5b9c5d5?auto=format&fit=crop&w=1200&q=80');
      background-size: cover;
      background-position: center;
      opacity: 0.12;
      filter: blur(2px);
      z-index: -2;
    }
    body::after {
      content: '';
      position: fixed;
      inset: 0;
      background: linear-gradient(180deg, rgba(15,17,20,.82), rgba(6,8,12,.96));
      z-index: -1;
    }
    .page {
      width: min(960px, calc(100vw - 32px));
      display: grid;
      grid-template-columns: 1fr 1.1fr;
      gap: 32px;
      padding: 32px;
    }
    .panel, .card {
      border-radius: 32px;
      padding: 36px;
      background: rgba(255,255,255,0.08);
      border: 1px solid rgba(255,255,255,0.16);
      backdrop-filter: blur(14px);
    }
    .panel h1, .card h2 { margin: 0; }
    .panel h1 {
      font-size: clamp(2.2rem, 4vw, 3.5rem);
      line-height: 1.05;
      color: #fff;
    }
    .panel p {
      margin: 24px 0 0;
      color: rgba(255,255,255,0.78);
      max-width: 520px;
      line-height: 1.75;
    }
    .badge {
      display: inline-flex;
      align-items: center;
      gap: 0.75rem;
      margin-top: 2rem;
      padding: 0.85rem 1.1rem;
      border-radius: 999px;
      border: 1px solid rgba(255,255,255,0.14);
      background: rgba(255,255,255,0.08);
      color: #e2e8f0;
      font-size: 0.95rem;
    }
    .badge::before { content: '🔌'; }
    .card {
      background: #ffffff;
      color: var(--text);
      box-shadow: 0 26px 90px rgba(6, 8, 12, 0.2);
      border: none;
    }
    label {
      display: block;
      margin-bottom: 8px;
      color: #374151;
      font-size: 0.95rem;
    }
    input, button, select {
      width: 100%;
      border: 1px solid #d1d5db;
      border-radius: 16px;
      padding: 14px 16px;
      font-size: 1rem;
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    input:focus, select:focus {
      outline: none;
      border-color: #93c5fd;
      box-shadow: 0 0 0 4px rgba(147, 197, 253, 0.2);
    }
    .field-grid {
      display: grid;
      gap: 18px;
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .field-grid.single { grid-template-columns: 1fr; }
    button {
      background: linear-gradient(135deg, #8ba1dc, #6b8fd6);
      color: #0f172a;
      border: none;
      cursor: pointer;
      border-radius: 999px;
      padding: 16px 24px;
      font-weight: 600;
      box-shadow: 0 18px 38px rgba(106, 126, 225, 0.22);
    }
    button:hover { transform: translateY(-1px); }
    .note {
      color: #6b7280;
      font-size: 0.95rem;
      margin-top: 8px;
    }
    .message {
      margin: 24px 0 0;
      border-radius: 22px;
      padding: 18px 20px;
      font-weight: 600;
    }
    .success { background: #eff6ff; color: #0f172a; border: 1px solid #bfdbfe; }
    .error { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    @media (max-width: 900px) {
      .page { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
<?php
$status = '';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $host = trim($_POST['host'] ?? 'localhost');
    $usuario = trim($_POST['usuario'] ?? 'root');
    $senha = trim($_POST['senha'] ?? '');
    $banco = trim($_POST['banco'] ?? 'plume');

    $conn = @mysqli_connect($host, $usuario, $senha, $banco);
    if ($conn) {
        $status = 'success';
        $message = "Conexão bem-sucedida com <strong>{$banco}</strong> em <strong>{$host}</strong>.";
        mysqli_close($conn);
    } else {
        $status = 'error';
        $message = 'Falha ao conectar: ' . mysqli_connect_error();
    }
}
?>
  <div class="page">
    <section class="panel">
      <h1>Conectar a base da Plume</h1>
      <p>Use esta tela para testar e validar a conexão com o banco de dados da loja. Após a conexão funcionar, inclua este arquivo em outras páginas para cadastrar, editar e listar produtos.</p>
      <div class="badge">Banco de dados · Produto · Plume</div>
    </section>

    <section class="card">
      <h2>Dados de conexão</h2>
      <p class="note">Informe host, usuário, senha e nome da base de dados usados pela sua aplicação.</p>

      <?php if ($message): ?>
        <div class="message <?php echo $status === 'success' ? 'success' : 'error'; ?>">
          <?php echo $message; ?>
        </div>
      <?php endif; ?>

      <form method="post" action="conexão.php">
        <div class="field-grid">
          <div>
            <label for="host">Host</label>
            <input type="text" id="host" name="host" placeholder="localhost" value="<?php echo htmlspecialchars($_POST['host'] ?? 'localhost'); ?>" required />
          </div>
          <div>
            <label for="usuario">Usuário</label>
            <input type="text" id="usuario" name="usuario" placeholder="root" value="<?php echo htmlspecialchars($_POST['usuario'] ?? 'root'); ?>" required />
          </div>
        </div>

        <div class="field-grid">
          <div>
            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" placeholder="Senha do banco" value="<?php echo htmlspecialchars($_POST['senha'] ?? ''); ?>" />
          </div>
          <div>
            <label for="banco">Banco de dados</label>
            <input type="text" id="banco" name="banco" placeholder="plume" value="<?php echo htmlspecialchars($_POST['banco'] ?? 'plume'); ?>" required />
          </div>
        </div>

        <div class="field-grid single">
          <div>
            <label for="observacao">Observação</label>
            <input type="text" id="observacao" readonly value="Use este arquivo para validar a conexão antes de integrar seu CRUD." />
          </div>
        </div>

        <button type="submit">Testar conexão</button>
      </form>
    </section>
  </div>
</body>
</html>

<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Plume · Cadastrar Produto</title>
  <style>
    :root {
      --bg: #0f1114;
      --surface: rgba(255,255,255,0.93);
      --surface-soft: rgba(255,255,255,0.85);
      --primary: #94b9e5;
      --primary-dark: #7da8d4;
      --text: #121212;
      --muted: #6b7280;
      --border: rgba(16,24,40,0.08);
      font-family: 'Inter', 'Segoe UI', sans-serif;
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: radial-gradient(circle at top, rgba(170, 206, 247, 0.2), transparent 35%),
                  linear-gradient(180deg, #121418 0%, #090b0f 100%);
      color: #fff;
    }

    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background-image: url('https://images.unsplash.com/photo-1512436991641-6745cdb1723f?auto=format&fit=crop&w=1200&q=80');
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
      background: linear-gradient(180deg, rgba(15,17,20,.76), rgba(10,12,15,.98));
      z-index: -1;
    }

    .container {
      width: min(980px, calc(100vw - 32px));
      display: grid;
      grid-template-columns: 1fr 1.1fr;
      gap: 32px;
      align-items: center;
      padding: 32px;
    }

    .hero {
      min-height: 560px;
      border-radius: 32px;
      background: rgba(255,255,255,0.08);
      border: 1px solid rgba(255,255,255,0.14);
      backdrop-filter: blur(16px);
      padding: 36px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .hero h1 {
      margin: 0;
      font-size: clamp(2rem, 4vw, 3.5rem);
      line-height: 1.05;
      color: #fff;
    }

    .hero p {
      margin: 20px 0 0;
      max-width: 440px;
      color: rgba(255,255,255,0.78);
      font-size: 1rem;
      line-height: 1.75;
    }

    .hero .badge {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      margin-top: 1.5rem;
      padding: 0.8rem 1rem;
      background: rgba(255,255,255,0.08);
      border: 1px solid rgba(255,255,255,0.12);
      color: #eef2ff;
      border-radius: 999px;
      width: fit-content;
      font-size: 0.95rem;
    }

    .hero .badge::before {
      content: '?';
      display: inline-block;
    }

    .form-card {
      border-radius: 32px;
      background: var(--surface);
      box-shadow: 0 24px 80px rgba(11, 15, 22, 0.22);
      padding: 32px;
      color: var(--text);
    }

    .form-card h2 {
      margin: 0 0 12px;
      font-size: 1.75rem;
      color: #111827;
    }

    .form-card p {
      margin: 0 0 24px;
      color: var(--muted);
      line-height: 1.75;
    }

    .field-group {
      display: grid;
      gap: 16px;
    }

    label {
      display: block;
      font-size: 0.95rem;
      margin-bottom: 8px;
      color: #374151;
    }

    input[type="text"],
    input[type="number"],
    textarea,
    select {
      width: 100%;
      border: 1px solid #d1d5db;
      border-radius: 16px;
      padding: 14px 16px;
      font-size: 1rem;
      background: #fff;
      color: #111827;
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    input:focus,
    textarea:focus,
    select:focus {
      outline: none;
      border-color: #93c5fd;
      box-shadow: 0 0 0 4px rgba(147, 197, 253, 0.2);
    }

    textarea {
      resize: vertical;
      min-height: 140px;
    }

    .form-grid {
      display: grid;
      gap: 16px;
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .form-grid.single {
      grid-template-columns: 1fr;
    }

    .submit-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      margin-top: 24px;
      flex-wrap: wrap;
    }

    .btn-primary {
      border: none;
      border-radius: 999px;
      padding: 16px 28px;
      font-size: 1rem;
      background: linear-gradient(135deg, #a7c0f4, #6b8fd6);
      color: #0f172a;
      cursor: pointer;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      box-shadow: 0 18px 40px rgba(106, 126, 225, 0.24);
    }

    .btn-primary:hover {
      transform: translateY(-1px);
      box-shadow: 0 24px 48px rgba(106, 126, 225, 0.3);
    }

    .small-note {
      color: #6b7280;
      font-size: 0.95rem;
    }

    .product-tagline {
      letter-spacing: 0.08em;
      text-transform: uppercase;
      font-size: 0.8rem;
      color: #dbeafe;
    }

    .success {
      margin-top: 20px;
      padding: 18px 20px;
      border-radius: 18px;
      border: 1px solid #a5f3fc;
      background: #ecfeff;
      color: #0f172a;
      font-weight: 600;
    }

    @media (max-width: 900px) {
      .container {
        grid-template-columns: 1fr;
      }

      .hero {
        order: 2;
      }
    }
  </style>
</head>
<body>
<?php
$message = '';
if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && !empty($_POST['nome_produto'])
    && !empty($_POST['categoria'])
    && !empty($_POST['preco'])
) {
    $nome = htmlspecialchars(trim($_POST['nome_produto']));
    $categoria = htmlspecialchars(trim($_POST['categoria']));
    $preco = number_format((float) $_POST['preco'], 2, ',', '.');
    $tamanho = htmlspecialchars(trim($_POST['tamanho'] ?? ''));
    $cor = htmlspecialchars(trim($_POST['cor'] ?? ''));
    $quantidade = (int) ($_POST['quantidade'] ?? 0);
    $descricao = htmlspecialchars(trim($_POST['descricao'] ?? ''));
    $imagem = htmlspecialchars(trim($_POST['imagem_url'] ?? ''));

    $message = "Produto cadastrado com sucesso! <strong>{$nome}</strong> para <strong>{$categoria}</strong>, preço R$ {$preco}.";
}
?>
  <div class="container">
    <section class="hero">
      <div>
        <div class="product-tagline">Cadastro de produtos · Plume</div>
        <h1>Adicione peças para masculino e feminino com estilo.</h1>
        <p>Use esta tela para cadastrar o estoque da sua loja Plume e registrar novidades em roupas, sapatos e acessórios para todos os públicos.</p>
      </div>
      <div class="badge">Plume | Loja de moda masculina e feminina</div>
    </section>

    <section class="form-card">
      <h2>Novo produto</h2>
      <p>Preencha os dados abaixo para cadastrar um item no catálogo da Plume.</p>

      <?php if ($message): ?>
        <div class="success"><?php echo $message; ?></div>
      <?php endif; ?>

      <form method="post" action="cadastrar.php">
        <div class="field-group">
          <div>
            <label for="nome_produto">Nome do produto</label>
            <input type="text" id="nome_produto" name="nome_produto" placeholder="Vestido floral, Camiseta básica, Jaqueta couro" required />
          </div>

          <div>
            <label for="categoria">Categoria</label>
            <select id="categoria" name="categoria" required>
              <option value="">Selecione</option>
              <option value="Masculino">Masculino</option>
              <option value="Feminino">Feminino</option>
              <option value="Unissex">Unissex</option>
            </select>
          </div>
        </div>

        <div class="form-grid">
          <div>
            <label for="preco">Preço (R$)</label>
            <input type="number" id="preco" name="preco" placeholder="199.90" step="0.01" min="0" required />
          </div>

          <div>
            <label for="tamanho">Tamanho</label>
            <input type="text" id="tamanho" name="tamanho" placeholder="P, M, G, 38, 40" />
          </div>

          <div>
            <label for="cor">Cor</label>
            <input type="text" id="cor" name="cor" placeholder="Preto, branco, azul" />
          </div>

          <div>
            <label for="quantidade">Quantidade em estoque</label>
            <input type="number" id="quantidade" name="quantidade" placeholder="0" min="0" />
          </div>
        </div>

        <div class="field-group">
          <div>
            <label for="imagem_url">URL da imagem</label>
            <input type="text" id="imagem_url" name="imagem_url" placeholder="https://..." />
          </div>

          <div class="single">
            <label for="descricao">Descrição do produto</label>
            <textarea id="descricao" name="descricao" placeholder="Descrição breve do item, tecido, uso e estilo"></textarea>
          </div>
        </div>

        <div class="submit-row">
          <span class="small-note">Campos obrigatórios: nome, categoria e preço.</span>
          <button type="submit" class="btn-primary">Cadastrar produto</button>
        </div>
      </form>
    </section>
  </div>
</body>
</html>

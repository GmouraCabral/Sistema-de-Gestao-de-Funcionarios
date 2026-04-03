<div class="page-header">
  <div>
    <h1 class="page-title">Cadastro de Cargos</h1>
    <p class="page-desc">Pesquise, cadastre, edite e exclua cargos da empresa.</p>
  </div>
</div>

<?php if (!empty($mensagem ?? '')): ?>
<div class="alert alert--<?= $tipoMensagem ?>">
  <span><?= htmlspecialchars($mensagem) ?></span>
  <button class="alert-close" onclick="this.parentElement.remove()">&times;</button>
</div>
<?php endif; ?>

<!-- Pesquisa -->
<div class="card">
  <div class="card-header">
    <h2>Pesquisar Cargo</h2>
  </div>
  <form method="GET" action="index.php" class="search-form">
    <input type="hidden" name="page" value="cargo">
    <div class="search-row">
      <div class="input-group flex-grow">
        <label for="pesquisa">Nome do Cargo</label>
        <input type="text" id="pesquisa" name="pesquisa" value="<?= htmlspecialchars($pesquisa ?? '') ?>"
          placeholder="Digite o nome do cargo...">
      </div>
      <button type="submit" class="btn btn--primary btn--search">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <circle cx="11" cy="11" r="7" />
          <path d="M21 21l-4.35-4.35" stroke-linecap="round" />
        </svg>
        Pesquisar
      </button>
    </div>
  </form>
</div>

<!-- Tabela de Resultados -->
<?php if (isset($_GET['pesquisa'])): ?>
<div class="card">
  <div class="card-header">
    <h2>Resultados</h2>
    <span class="badge"><?= count($cargos ?? []) ?> registro(s)</span>
  </div>
  <?php if (empty($cargos)): ?>
  <div class="empty-state">
    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" opacity="0.4">
      <circle cx="11" cy="11" r="7" />
      <path d="M21 21l-4.35-4.35" stroke-linecap="round" />
    </svg>
    <p>
      Nenhum cargo encontrado
      <?php if (!empty($pesquisa)): ?>
      para "<strong><?= htmlspecialchars($pesquisa) ?></strong>"
      <?php endif; ?>
    </p>
  </div>
  <?php else: ?>
  <div class="table-wrap">
    <table class="data-table" id="tabelaCargos">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nome</th>
          <th>Descrição</th>
          <th>Salário Base</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($cargos as $cargo): ?>
        <tr data-id="<?= $cargo['id'] ?>" class="clickable-row">
          <td class="td-id"><?= $cargo['id'] ?></td>
          <td><?= htmlspecialchars($cargo['nome']) ?></td>
          <td class="td-desc"><?= htmlspecialchars($cargo['descricao'] ?? '—') ?></td>
          <td class="td-money">R$ <?= number_format($cargo['salario_base'], 2, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</div>
<?php endif; ?>

<!-- Formulário -->
<div class="card">
  <div class="card-header">
    <h2 id="formTitle">Novo Cargo</h2>
    <button type="button" class="btn btn--outline btn--sm" id="btnNovo" onclick="limparFormCargo()">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
        <path d="M12 5v14M5 12h14" stroke-linecap="round" />
      </svg>
      Novo
    </button>
  </div>
  <form method="POST" action="index.php?page=cargo&action=salvar" id="formCargo" onsubmit="return validarFormCargo()">
    <input type="hidden" name="id" id="cargo_id" value="">

    <div class="form-grid form-grid--2">
      <div class="input-group">
        <label for="nome">Nome do Cargo <span class="required">*</span></label>
        <input type="text" id="nome" name="nome" required placeholder="Ex: Analista de Qualidade">
      </div>
      <div class="input-group">
        <label for="salario_base">Salário Base (R$) <span class="required">*</span></label>
        <input type="text" id="salario_base" name="salario_base" required placeholder="0,00"
          oninput="mascaraDinheiro(this)">
      </div>
    </div>

    <div class="input-group">
      <label for="descricao">Descrição</label>
      <textarea id="descricao" name="descricao" rows="3" placeholder="Descrição das atividades do cargo..."></textarea>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn--primary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        Salvar
      </button>
      <button type="button" class="btn btn--danger" id="btnExcluir" onclick="excluirCargo()" style="display:none">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <path d="M3 6h18M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6" />
        </svg>
        Excluir
      </button>
    </div>
  </form>

  <!-- Form oculto para exclusão -->
  <form method="POST" action="index.php?page=cargo&action=excluir" id="formExcluir" style="display:none">
    <input type="hidden" name="id" id="excluir_id">
  </form>
</div>
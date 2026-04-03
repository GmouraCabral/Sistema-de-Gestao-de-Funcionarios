<div class="page-header">
  <div>
    <h1 class="page-title">Relatório de Funcionários</h1>
    <p class="page-desc">Visualize as informações consolidadas de todos os funcionários cadastrados.</p>
  </div>
</div>

<!-- Filtros -->
<div class="card">
  <div class="card-header">
    <h2>Filtros</h2>
  </div>
  <form method="GET" action="index.php" class="search-form">
    <input type="hidden" name="page" value="relatorio">
    <div class="search-row">
      <div class="input-group flex-grow">
        <label for="filtro_nome">Nome do Funcionário</label>
        <input type="text" id="filtro_nome" name="filtro_nome" value="<?= htmlspecialchars($filtroNome ?? '') ?>"
          placeholder="Filtrar por nome...">
      </div>
      <div class="input-group flex-grow">
        <label for="filtro_cargo">Cargo</label>
        <input type="text" id="filtro_cargo" name="filtro_cargo" value="<?= htmlspecialchars($filtroCargo ?? '') ?>"
          placeholder="Filtrar por cargo...">
      </div>
      <button type="submit" class="btn btn--primary btn--search">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <circle cx="11" cy="11" r="7" />
          <path d="M21 21l-4.35-4.35" stroke-linecap="round" />
        </svg>
        Filtrar
      </button>
      <?php if (!empty($filtroNome ?? '') || !empty($filtroCargo ?? '')): ?>
      <a href="index.php?page=relatorio" class="btn btn--outline btn--search">Limpar</a>
      <?php endif; ?>
    </div>
  </form>
</div>

<!-- Relatório -->
<div class="card">
  <div class="card-header">
    <h2>Funcionários</h2>
    <span class="badge"><?= count($funcionarios ?? []) ?> registro(s)</span>
  </div>
  <?php if (empty($funcionarios)): ?>
  <div class="empty-state">
    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" opacity="0.4">
      <path d="M3 3v18h18" />
      <path d="M7 16l4-6 4 3 5-7" stroke-linecap="round" stroke-linejoin="round" />
    </svg>
    <p>Nenhum funcionário encontrado com os filtros aplicados.</p>
  </div>
  <?php else: ?>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Nome</th>
          <th>Telefone</th>
          <th>Cargo</th>
          <th>Salário</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($funcionarios as $func): ?>
        <tr>
          <td><?= htmlspecialchars($func['nome']) ?></td>
          <td class="td-mono"><?= htmlspecialchars($func['telefone'] ?? '—') ?></td>
          <td><?= htmlspecialchars($func['cargo']) ?></td>
          <td class="td-money">R$ <?= number_format($func['salario'], 2, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr class="total-row">
          <td colspan="3"><strong>Total de Salários</strong></td>
          <td class="td-money"><strong>R$ <?= number_format($totalSalario, 2, ',', '.') ?></strong></td>
        </tr>
      </tfoot>
    </table>
  </div>
  <?php endif; ?>
</div>
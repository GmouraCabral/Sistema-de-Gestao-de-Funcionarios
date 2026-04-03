<div class="page-header">
  <div>
    <h1 class="page-title">Cadastro de Funcionários</h1>
    <p class="page-desc">Pesquise por nome ou CPF, cadastre novos funcionários ou edite registros existentes.</p>
  </div>
</div>

<?php if ($mensagem ?? ''): ?>
<div class="alert alert--<?= $tipoMensagem ?>">
  <span><?= htmlspecialchars($mensagem) ?></span>
  <button class="alert-close" onclick="this.parentElement.remove()">&times;</button>
</div>
<?php endif; ?>

<!-- Pesquisa -->
<div class="card">
  <div class="card-header">
    <h2>Pesquisar Funcionário</h2>
  </div>
  <form method="GET" action="index.php" class="search-form">
    <input type="hidden" name="page" value="funcionario">
    <div class="search-row">
      <div class="input-group flex-grow">
        <label for="pesquisa_nome">Nome</label>
        <input type="text" id="pesquisa_nome" name="pesquisa_nome" value="<?= htmlspecialchars($pesquisaNome ?? '') ?>"
          placeholder="Nome do funcionário...">
      </div>
      <div class="input-group">
        <label for="pesquisa_cpf">CPF</label>
        <input type="text" id="pesquisa_cpf" name="pesquisa_cpf" value="<?= htmlspecialchars($pesquisaCpf ?? '') ?>"
          placeholder="000.000.000-00" oninput="mascaraCPF(this)">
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
<?php if (isset($_GET['pesquisa_nome']) || isset($_GET['pesquisa_cpf'])): ?>
<div class="card">
  <div class="card-header">
    <h2>Resultados</h2>
    <span class="badge"><?= count($funcionarios) ?> registro(s)</span>
  </div>
  <?php if (empty($funcionarios)): ?>
  <div class="empty-state">
    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" opacity="0.4">
      <circle cx="12" cy="8" r="4" />
      <path d="M5 21c0-4 3-7 7-7s7 3 7 7" />
    </svg>
    <p>Nenhum funcionário encontrado.</p>
  </div>
  <?php else: ?>
  <div class="table-wrap">
    <table class="data-table" id="tabelaFuncionarios">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nome</th>
          <th>CPF</th>
          <th>Cargo</th>
          <th>Telefone</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($funcionarios as $func): ?>
        <tr data-id="<?= $func['id'] ?>" class="clickable-row">
          <td class="td-id"><?= $func['id'] ?></td>
          <td><?= htmlspecialchars($func['nome']) ?></td>
          <td class="td-mono"><?= htmlspecialchars($func['cpf']) ?></td>
          <td><?= htmlspecialchars($func['cargo_nome']) ?></td>
          <td class="td-mono"><?= htmlspecialchars($func['telefone'] ?? '—') ?></td>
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
    <h2 id="formTitle">Novo Funcionário</h2>
    <button type="button" class="btn btn--outline btn--sm" id="btnNovo" onclick="limparFormFuncionario()">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
        <path d="M12 5v14M5 12h14" stroke-linecap="round" />
      </svg>
      Novo
    </button>
  </div>
  <form method="POST" action="index.php?page=funcionario&action=salvar" id="formFuncionario"
    onsubmit="return validarFormFuncionario()">
    <input type="hidden" name="id" id="func_id" value="">

    <div class="form-grid form-grid--2">
      <div class="input-group">
        <label for="func_nome">Nome Completo <span class="required">*</span></label>
        <input type="text" id="func_nome" name="nome" required placeholder="Nome completo do funcionário">
      </div>
      <div class="input-group">
        <label for="func_cpf">CPF <span class="required">*</span></label>
        <input type="text" id="func_cpf" name="cpf" required placeholder="000.000.000-00" maxlength="14"
          oninput="mascaraCPF(this)">
      </div>
    </div>

    <div class="form-grid form-grid--3">
      <div class="input-group">
        <label for="func_nascimento">Data de Nascimento <span class="required">*</span></label>
        <input type="date" id="func_nascimento" name="data_nascimento" required>
      </div>
      <div class="input-group">
        <label for="func_telefone">Telefone</label>
        <input type="text" id="func_telefone" name="telefone" placeholder="(00) 00000-0000" maxlength="15"
          oninput="mascaraTelefone(this)">
      </div>
      <div class="input-group">
        <label for="func_email">E-mail</label>
        <input type="email" id="func_email" name="email" placeholder="email@exemplo.com">
      </div>
    </div>

    <div class="input-group">
      <label for="func_endereco">Endereço</label>
      <input type="text" id="func_endereco" name="endereco" placeholder="Rua, número, bairro, cidade - UF">
    </div>

    <div class="form-grid form-grid--3">
      <div class="input-group">
        <label for="func_cargo">Cargo <span class="required">*</span></label>
        <select id="func_cargo" name="cargo_id" required>
          <option value="">Selecione um cargo</option>
          <?php foreach ($cargos as $c): ?>
          <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nome']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="input-group">
        <label for="func_salario">Salário (R$) <span class="required">*</span></label>
        <input type="text" id="func_salario" name="salario" required placeholder="0,00" oninput="mascaraDinheiro(this)">
      </div>
      <div class="input-group">
        <label for="func_admissao">Data de Admissão <span class="required">*</span></label>
        <input type="date" id="func_admissao" name="data_admissao" required>
      </div>
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn--primary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        Salvar
      </button>
      <button type="button" class="btn btn--danger" id="btnExcluirFunc" onclick="excluirFuncionario()"
        style="display:none">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
          <path d="M3 6h18M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6" />
        </svg>
        Excluir
      </button>
    </div>
  </form>

  <form method="POST" action="index.php?page=funcionario&action=excluir" id="formExcluirFunc" style="display:none">
    <input type="hidden" name="id" id="excluir_func_id">
  </form>
</div>
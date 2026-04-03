// ===========================
// MÁSCARAS DE INPUT
// ===========================

function mascaraCPF(input) {
    let v = input.value.replace(/\D/g, '').substring(0, 11);
    v = v.replace(/(\d{3})(\d)/, '$1.$2');
    v = v.replace(/(\d{3})(\d)/, '$1.$2');
    v = v.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
    input.value = v;
}

function mascaraTelefone(input) {
    let v = input.value.replace(/\D/g, '').substring(0, 11);
    v = v.replace(/^(\d{2})(\d)/, '($1) $2');
    v = v.replace(/(\d{5})(\d)/, '$1-$2');
    input.value = v;
}

function mascaraDinheiro(input) {
    let v = input.value.replace(/\D/g, '');
    if (v === '') { input.value = ''; return; }
    v = (parseInt(v) / 100).toFixed(2);
    v = v.replace('.', ',');
    v = v.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    input.value = v;
}

// ===========================
// VALIDAÇÃO CPF (client-side)
// ===========================

function validarCPF(cpf) {
    cpf = cpf.replace(/\D/g, '');
    if (cpf.length !== 11) return false;
    if (/^(\d)\1{10}$/.test(cpf)) return false;

    let soma = 0;
    for (let i = 0; i < 9; i++) soma += parseInt(cpf[i]) * (10 - i);
    let resto = soma % 11;
    let d1 = resto < 2 ? 0 : 11 - resto;
    if (parseInt(cpf[9]) !== d1) return false;

    soma = 0;
    for (let i = 0; i < 10; i++) soma += parseInt(cpf[i]) * (11 - i);
    resto = soma % 11;
    let d2 = resto < 2 ? 0 : 11 - resto;
    return parseInt(cpf[10]) === d2;
}

// ===========================
// CARGO - FUNÇÕES
// ===========================

function limparFormCargo() {
    document.getElementById('cargo_id').value = '';
    document.getElementById('nome').value = '';
    document.getElementById('descricao').value = '';
    document.getElementById('salario_base').value = '';
    document.getElementById('formTitle').textContent = 'Novo Cargo';
    document.getElementById('btnExcluir').style.display = 'none';

    // Remover seleção da tabela
    document.querySelectorAll('#tabelaCargos .clickable-row').forEach(r => r.classList.remove('selected'));
}

function validarFormCargo() {
    const nome = document.getElementById('nome').value.trim();
    if (!nome) {
        alert('O nome do cargo é obrigatório.');
        return false;
    }
    return true;
}

function excluirCargo() {
    const id = document.getElementById('cargo_id').value;
    if (!id) return;
    if (confirm('Tem certeza que deseja excluir este cargo?')) {
        document.getElementById('excluir_id').value = id;
        document.getElementById('formExcluir').submit();
    }
}

function selecionarCargo(id) {
    fetch('index.php?page=cargo&action=buscar&id=' + id)
        .then(res => res.json())
        .then(data => {
            if (data.erro) {
                alert(data.erro);
                return;
            }
            document.getElementById('cargo_id').value = data.id;
            document.getElementById('nome').value = data.nome;
            document.getElementById('descricao').value = data.descricao || '';

            // Formatar salário
            let sal = parseFloat(data.salario_base).toFixed(2).replace('.', ',');
            sal = sal.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            document.getElementById('salario_base').value = sal;

            document.getElementById('formTitle').textContent = 'Editar Cargo #' + data.id;
            document.getElementById('btnExcluir').style.display = 'inline-flex';

            // Scroll suave até o form
            document.getElementById('formCargo').scrollIntoView({ behavior: 'smooth', block: 'center' });
        })
        .catch(err => console.error('Erro:', err));
}

// FUNCIONÁRIO - FUNÇÕES

function limparFormFuncionario() {
    document.getElementById('func_id').value = '';
    document.getElementById('func_nome').value = '';
    document.getElementById('func_cpf').value = '';
    document.getElementById('func_nascimento').value = '';
    document.getElementById('func_telefone').value = '';
    document.getElementById('func_email').value = '';
    document.getElementById('func_endereco').value = '';
    document.getElementById('func_cargo').value = '';
    document.getElementById('func_salario').value = '';
    document.getElementById('func_admissao').value = '';
    document.getElementById('formTitle').textContent = 'Novo Funcionário';
    document.getElementById('btnExcluirFunc').style.display = 'none';

    document.querySelectorAll('#tabelaFuncionarios .clickable-row').forEach(r => r.classList.remove('selected'));
}

function validarFormFuncionario() {
    const nome = document.getElementById('func_nome').value.trim();
    const cpf = document.getElementById('func_cpf').value.trim();
    const nascimento = document.getElementById('func_nascimento').value;
    const cargo = document.getElementById('func_cargo').value;

    if (!nome) {
        alert('O nome do funcionário é obrigatório.');
        return false;
    }

    if (!validarCPF(cpf)) {
        alert('CPF inválido. Verifique o número informado.');
        return false;
    }

    if (!nascimento) {
        alert('A data de nascimento é obrigatória.');
        return false;
    }

    // Verificar data futura
    const dataNasc = new Date(nascimento);
    const hoje = new Date();
    if (dataNasc > hoje) {
        alert('A data de nascimento não pode ser no futuro.');
        return false;
    }

    // Verificar idade mínima (14 anos)
    let idade = hoje.getFullYear() - dataNasc.getFullYear();
    const m = hoje.getMonth() - dataNasc.getMonth();
    if (m < 0 || (m === 0 && hoje.getDate() < dataNasc.getDate())) idade--;
    if (idade < 14) {
        alert('O funcionário deve ter no mínimo 14 anos.');
        return false;
    }

    if (!cargo) {
        alert('Selecione um cargo.');
        return false;
    }

    return true;
}

function excluirFuncionario() {
    const id = document.getElementById('func_id').value;
    if (!id) return;
    if (confirm('Tem certeza que deseja excluir este funcionário?')) {
        document.getElementById('excluir_func_id').value = id;
        document.getElementById('formExcluirFunc').submit();
    }
}

function selecionarFuncionario(id) {
    fetch('index.php?page=funcionario&action=buscar&id=' + id)
        .then(res => res.json())
        .then(data => {
            if (data.erro) {
                alert(data.erro);
                return;
            }
            document.getElementById('func_id').value = data.id;
            document.getElementById('func_nome').value = data.nome;
            document.getElementById('func_cpf').value = data.cpf;
            document.getElementById('func_nascimento').value = data.data_nascimento;
            document.getElementById('func_telefone').value = data.telefone || '';
            document.getElementById('func_email').value = data.email || '';
            document.getElementById('func_endereco').value = data.endereco || '';
            document.getElementById('func_cargo').value = data.cargo_id;

            let sal = parseFloat(data.salario).toFixed(2).replace('.', ',');
            sal = sal.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            document.getElementById('func_salario').value = sal;

            document.getElementById('func_admissao').value = data.data_admissao;
            document.getElementById('formTitle').textContent = 'Editar Funcionário #' + data.id;
            document.getElementById('btnExcluirFunc').style.display = 'inline-flex';

            document.getElementById('formFuncionario').scrollIntoView({ behavior: 'smooth', block: 'center' });
        })
        .catch(err => console.error('Erro:', err));
}

// EVENT LISTENERS

document.addEventListener('DOMContentLoaded', function () {
    // Clique nas linhas da tabela de cargos
    document.querySelectorAll('#tabelaCargos .clickable-row').forEach(row => {
        row.addEventListener('click', function () {
            document.querySelectorAll('#tabelaCargos .clickable-row').forEach(r => r.classList.remove('selected'));
            this.classList.add('selected');
            selecionarCargo(this.dataset.id);
        });
    });

    // Clique nas linhas da tabela de funcionários
    document.querySelectorAll('#tabelaFuncionarios .clickable-row').forEach(row => {
        row.addEventListener('click', function () {
            document.querySelectorAll('#tabelaFuncionarios .clickable-row').forEach(r => r.classList.remove('selected'));
            this.classList.add('selected');
            selecionarFuncionario(this.dataset.id);
        });
    });

    // Auto-remover alertas após 6s
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(() => alert.remove(), 300);
        }, 6000);
    });

    // Dropdown do menu
    const dropdown = document.querySelector('.nav-dropdown');
    if (dropdown) {
        const btn = dropdown.querySelector('.nav-btn');
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            dropdown.classList.toggle('open');
        });

        document.addEventListener('click', function () {
            dropdown.classList.remove('open');
        });
    }
});

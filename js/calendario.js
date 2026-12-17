const botaoQuando = document.querySelector('#quando-botao');
const textoQuando = document.querySelector('#quando-texto');
const campoQuando = document.querySelector('#quando');
const calendario = document.querySelector('#quando-calendario');
const tituloMes = document.querySelector('#calendario-mes');
const corpoDias = document.querySelector('#calendario-dias');
const botaoAnterior = document.querySelector('#calendario-anterior');
const botaoSeguinte = document.querySelector('#calendario-seguinte');
const botaoLimpar = document.querySelector('#calendario-limpar');
const botaoFeito = document.querySelector('#calendario-feito');

const nomesMeses = [
  'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho',
  'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro',
];

const hoje = new Date();
hoje.setHours(0, 0, 0, 0);

let mesAtual = new Date(hoje.getFullYear(), hoje.getMonth(), 1);
let diaEscolhido = null;

function escreverData(data) {
  const mes = String(data.getMonth() + 1).padStart(2, '0');
  const dia = String(data.getDate()).padStart(2, '0');
  return `${data.getFullYear()}-${mes}-${dia}`;
}

function abrirCalendario() {
  calendario.classList.remove('hidden');
  botaoQuando.setAttribute('aria-expanded', 'true');
}

function fecharCalendario() {
  calendario.classList.add('hidden');
  botaoQuando.setAttribute('aria-expanded', 'false');
}

function escolherDia(botaoDia) {
  const numero = Number(botaoDia.textContent);
  diaEscolhido = new Date(mesAtual.getFullYear(), mesAtual.getMonth(), numero);
  textoQuando.textContent = diaEscolhido.toLocaleDateString('pt-PT', { day: 'numeric', month: 'long' });
  campoQuando.value = escreverData(diaEscolhido);
  desenharMes();
}

function desenharMes() {
  const ano = mesAtual.getFullYear();
  const mes = mesAtual.getMonth();
  tituloMes.textContent = `${nomesMeses[mes]} ${ano}`;

  const diasNoMes = new Date(ano, mes + 1, 0).getDate();
  const posicaoDoDia1 = (new Date(ano, mes, 1).getDay() + 6) % 7;

  let linhas = '';
  let celulas = '<td></td>'.repeat(posicaoDoDia1);

  for (let dia = 1; dia <= diasNoMes; dia++) {
    const data = new Date(ano, mes, dia);
    let classes = 'dia-calendario w-full';
    let desativado = '';

    if (data < hoje) {
      classes += ' dia-passado';
      desativado = ' disabled';
    } else {
      classes += ' cursor-pointer';
    }
    if (data.getTime() === hoje.getTime()) {
      classes += ' dia-hoje';
    }
    if (diaEscolhido && data.getTime() === diaEscolhido.getTime()) {
      classes += ' dia-escolhido';
    }

    celulas += `<td class="celula-dia"><button type="button" class="${classes}"${desativado}>${dia}</button></td>`;

    if ((posicaoDoDia1 + dia) % 7 === 0) {
      linhas += `<tr>${celulas}</tr>`;
      celulas = '';
    }
  }
  if (celulas !== '') {
    linhas += `<tr>${celulas}</tr>`;
  }
  corpoDias.innerHTML = linhas;

  corpoDias.querySelectorAll('button').forEach((botaoDia) => {
    botaoDia.addEventListener('click', () => escolherDia(botaoDia));
  });

  if (ano === hoje.getFullYear() && mes === hoje.getMonth()) {
    botaoAnterior.classList.add('invisible');
  } else {
    botaoAnterior.classList.remove('invisible');
  }
}

botaoQuando.addEventListener('click', () => {
  if (calendario.classList.contains('hidden')) {
    abrirCalendario();
  } else {
    fecharCalendario();
  }
});

botaoAnterior.addEventListener('click', () => {
  mesAtual = new Date(mesAtual.getFullYear(), mesAtual.getMonth() - 1, 1);
  desenharMes();
});

botaoSeguinte.addEventListener('click', () => {
  mesAtual = new Date(mesAtual.getFullYear(), mesAtual.getMonth() + 1, 1);
  desenharMes();
});

botaoLimpar.addEventListener('click', () => {
  diaEscolhido = null;
  textoQuando.textContent = 'Qualquer dia';
  campoQuando.value = '';
  desenharMes();
});

botaoFeito.addEventListener('click', fecharCalendario);

document.addEventListener('keydown', (evento) => {
  if (evento.key === 'Escape' && !calendario.classList.contains('hidden')) {
    fecharCalendario();
    botaoQuando.focus();
  }
});

document.addEventListener('click', (evento) => {
  if (!evento.target.isConnected) {
    return;
  }
  if (!botaoQuando.contains(evento.target) && !calendario.contains(evento.target)) {
    fecharCalendario();
  }
});

desenharMes();
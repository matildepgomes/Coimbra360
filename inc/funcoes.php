<?php
date_default_timezone_set('Europe/Lisbon');

const DIAS_SEMANA = ['domingo', 'segunda-feira', 'terça-feira', 'quarta-feira', 'quinta-feira', 'sexta-feira', 'sábado'];
const DIAS_CURTOS = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
const MESES = ['janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];
const MESES_CURTOS = ['jan', 'fev', 'mar', 'abr', 'mai', 'jun', 'jul', 'ago', 'set', 'out', 'nov', 'dez'];
const FUNCOES = ['Hospedeira', 'Assistente de sala', 'Bilheteira', 'Promotor', 'Montagem', 'Bar'];

const SQL_EVENTOS = "SELECT e.*, c.nome AS categoria,
        COALESCE(l.nome, e.local_outro) AS local,
        COALESCE(l.morada, l.zona) AS detalhe_local
    FROM eventos e
    JOIN categorias c ON c.id = e.categoria_id
    LEFT JOIN locais l ON l.id = e.local_id";

function e($texto)
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

function data_extenso($data)
{
    $t = strtotime($data);
    return DIAS_SEMANA[date('w', $t)] . ', ' . date('j', $t) . ' de ' . MESES[date('n', $t) - 1];
}

function data_curta($data)
{
    $t = strtotime($data);
    return DIAS_CURTOS[date('w', $t)] . ', ' . date('j', $t) . ' ' . MESES_CURTOS[date('n', $t) - 1];
}

function mes_curto($data)
{
    return MESES_CURTOS[date('n', strtotime($data)) - 1];
}

function formatar_preco($preco, $desde = 0)
{
    if ($preco === null) {
        return 'Por indicar';
    }
    if ((float) $preco == 0) {
        return 'Grátis';
    }
    $texto = rtrim(rtrim(number_format($preco, 2, ',', ''), '0'), ',') . ' €';
    return $desde ? 'desde ' . $texto : $texto;
}

function fim_de_semana()
{
    $dia = (int) date('N');
    $hoje = strtotime('today');
    if ($dia == 7) {
        return [date('Y-m-d', $hoje), date('Y-m-d', $hoje)];
    }
    if ($dia == 6) {
        return [date('Y-m-d', $hoje), date('Y-m-d', strtotime('+1 day', $hoje))];
    }
    $sabado = strtotime('+' . (6 - $dia) . ' days', $hoje);
    return [date('Y-m-d', $sabado), date('Y-m-d', strtotime('+1 day', $sabado))];
}

function chip($nome, $valor, $texto, $marcado = false)
{
    $classes = 'block rounded-full border border-slate-300 bg-white px-3 py-1.5 text-sm peer-checked:bg-sky-700 peer-checked:border-sky-700 peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-sky-600';
    echo '<label class="cursor-pointer"><input type="radio" name="' . e($nome) . '" value="' . e($valor) . '" class="peer sr-only"' . ($marcado ? ' checked' : '') . '><span class="' . $classes . '">' . e($texto) . '</span></label>';
}
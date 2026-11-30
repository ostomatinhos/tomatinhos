<?php


function m_celula($c)
{
    $classe = '';
    if (strpos($c, '~') === 0) {
        $classe = ' class="suave"';
        $c = substr($c, 1);
    }
    if (preg_match('/^(−?)([0-9]+)\/([0-9]+)$/u', $c, $p)) {
        $c = $p[1] . '<span class="frac"><span>' . $p[2] . '</span><span>' . $p[3] . '</span></span>';
    }
    return '<span' . $classe . '>' . $c . '</span>';
}

function M($texto, $classe = '')
{
    $linhas = array_values(array_filter(array_map('trim', explode(';', $texto)), 'strlen'));
    $colunas = 0;
    $celulas = '';
    foreach ($linhas as $linha) {
        $itens = preg_split('/\s+/u', $linha);
        $colunas = max($colunas, count($itens));
        foreach ($itens as $item) {
            $celulas .= m_celula($item);
        }
    }
    return '<span class="mat ' . $classe . '"><span class="mat-corpo" style="--cols:' . $colunas . '">'
         . $celulas . '</span></span>';
}

function D($texto)
{
    return M($texto, 'mat-det');
}

function fm($texto)
{
    $seguro = htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
    return preg_replace_callback('/\[\[(.+?)\]\]/u', function ($m) {
        return M($m[1]);
    }, $seguro);
}

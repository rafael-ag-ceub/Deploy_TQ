<?php
/**
 * Configuração do SGCP.
 * 
 * testenado
 * 
 * driver:
 *   'auto'  -> tenta MySQL; se não houver MySQL ligado, usa arquivos JSON (modo demonstração)
 *   'mysql' -> exige MySQL (erro se não conectar)
 *   'json'  -> sempre arquivos JSON em storage/data (não precisa de banco)
 *
 * regras_rigidas:
 *   false -> MODO LIVRE: as regras do documento (prazos, perfil, campos) viram apenas AVISOS.
 *            Nada bloqueia o uso, bom para testar telas, botões e responsividade.
 *   true  -> as regras bloqueiam, como nos casos de uso (útil para executar os casos de teste).
 */
return [
    'app_nome'       => 'SGCP',
    'timezone'       => 'America/Sao_Paulo',
    'driver'         => 'auto',
    'regras_rigidas' => false,
    'db' => [
        'host' => '127.0.0.1',
        'port' => 3306,
        'name' => 'sgcp',
        'user' => 'root',   // padrão do XAMPP
        'pass' => '',       // padrão do XAMPP (sem senha)
    ],
];

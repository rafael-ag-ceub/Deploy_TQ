<?php
/**
 * Contrato de persistência. Há duas implementações com o MESMO comportamento:
 *  - MysqlStore (PDO + MySQL)
 *  - JsonStore  (arquivos em storage/data, para rodar sem banco)
 * $where: ['coluna' => valor | null | [lista]]   $order: 'coluna' ou 'coluna DESC, outra'
 */
interface Store
{
    function all($t, $where = [], $order = null);
    function find($t, $id);
    function first($t, $where = [], $order = null);
    function count($t, $where = []);
    function insert($t, array $d);
    function update($t, $id, array $d);
    function delete($t, $id);
    function deleteWhere($t, array $where);
    function truncateAll();
    function nome();
}

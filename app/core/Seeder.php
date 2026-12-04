<?php
/**
 * Massa de dados de referência (a mesma dos artefatos de teste):
 * Concurso Edital nº 01/2026 - Companhia de Saneamento do Planalto (CSP), cargo Analista de Sistemas, provas P1 a P4.
 */
class Seeder
{
    private static function respostas($gab, $acertos)
    {
        $s = '';
        for ($i = 0; $i < strlen($gab); $i++) {
            $g = $gab[$i];
            $s .= $i < $acertos ? $g : chr((ord($g) - 65 + 1) % 5 + 65);   // erra "uma letra à frente"
        }
        return $s;
    }

    static function run()
    {
        // ---- Usuários de teste (senha Sup@2026) ----
        Usuario::create(['login' => 'ds.teste', 'nome' => 'Operador de Seleção', 'perfil' => 'selecao', 'senha' => 'Sup@2026']);
        Usuario::create(['login' => 'dr.teste', 'nome' => 'Operador de Resultados', 'perfil' => 'resultados', 'senha' => 'Sup@2026']);
        Usuario::create(['login' => 'supervisor.teste', 'nome' => 'Supervisor de Seleção', 'perfil' => 'supervisor', 'senha' => 'Sup@2026']);

        // ---- Concurso, cargo e localidades ----
        $cid = Concurso::create(['empresa' => 'Companhia de Saneamento do Planalto — CSP', 'edital' => '01/2026', 'data_publicacao' => '2026-01-05',
            'taxa' => 85, 'inscricao_inicio' => '2026-01-12', 'inscricao_fim' => '2026-02-11', 'pct_conjunto' => 30]);
        $cargo = Cargo::create(['concurso_id' => $cid, 'nome' => 'Analista de Sistemas']);
        $rj = Localidade::create(['cargo_id' => $cargo, 'uf' => 'RJ', 'municipio' => 'Rio de Janeiro', 'vagas' => 5, 'vagas_pcd' => 1]);
        $bh = Localidade::create(['cargo_id' => $cargo, 'uf' => 'MG', 'municipio' => 'Belo Horizonte', 'vagas' => 10, 'vagas_pcd' => 1]);
        $_SESSION['concurso_id'] = $cid;

        // ---- Provas P1 a P4 ----
        $p1 = Prova::create(['cargo_id' => $cargo, 'codigo' => 'P1', 'tipo' => 'objetiva', 'area' => 'Língua Portuguesa e Raciocínio Lógico', 'q_ini' => 1, 'q_fim' => 20,
            'pontos_questao' => 1, 'peso' => 1, 'carater' => 'eliminatoria', 'data_prova' => '2026-03-15', 'pct_min' => 20, 'ordem_desempate' => 3]);
        $p2 = Prova::create(['cargo_id' => $cargo, 'codigo' => 'P2', 'tipo' => 'objetiva', 'area' => 'Conhecimentos Específicos', 'q_ini' => 21, 'q_fim' => 50,
            'pontos_questao' => 1, 'peso' => 2, 'carater' => 'eliminatoria', 'data_prova' => '2026-03-15', 'pct_min' => 20, 'ordem_desempate' => 1]);
        $p3 = Prova::create(['cargo_id' => $cargo, 'codigo' => 'P3', 'tipo' => 'discursiva', 'area' => 'Redação Técnica', 'pontos_questao' => null, 'peso' => 2,
            'carater' => 'classificatoria', 'data_prova' => '2026-03-21', 'pct_min' => 0, 'ordem_desempate' => 2]);
        $p4 = Prova::create(['cargo_id' => $cargo, 'codigo' => 'P4', 'tipo' => 'pratica', 'area' => 'Prática de Informática', 'pontos_questao' => null, 'peso' => 1,
            'carater' => 'eliminatoria', 'data_prova' => '2026-03-22', 'pct_min' => 50, 'ordem_desempate' => null]);

        // ---- Gabarito oficial ----
        $g1 = str_repeat('ABCDE', 4);   // Q1..Q20
        $g2 = str_repeat('ABCDE', 6);   // Q21..Q50 (Q21 = A)
        GabaritoOficial::salvarTudo(Prova::find($p1), $g1);
        GabaritoOficial::salvarTudo(Prova::find($p2), $g2);

        // ---- Candidatos: [nome, cpf, nasc, sexo, loc, rua, bairro, cep, cidade, uf, tel, email, pcd, acertosP1(null=ausente), acertosP2, notaP3, notaP4]
        $dados = [
            ['Maria Fernanda Souza', '123.456.789-09', '1995-03-14', 'Feminino', $rj, 'Rua das Acácias', '120', 'apto 301', 'Centro', '20010-000', 'Rio de Janeiro', 'RJ', '(21) 99876-5432', 'maria.souza@email.com', 0, '', 16, 24, 8.0, 7.0],
            ['João Pedro Lima', '987.654.321-00', '1990-08-02', 'Masculino', $bh, 'Av. Afonso Pena', '1500', '', 'Centro', '30130-003', 'Belo Horizonte', 'MG', '(31) 98877-1122', 'joao.lima@email.com', 0, '', null, 18, 6.0, 6.0],
            ['Carlos Henrique Alves', '111.444.777-35', '1988-11-30', 'Masculino', $bh, 'Rua da Bahia', '800', 'sala 5', 'Lourdes', '30160-011', 'Belo Horizonte', 'MG', '(31) 99123-4455', 'carlos.alves@email.com', 1, 'Deficiência física — membro inferior', 3, 20, 6.0, 6.0],
            ['Fernanda Rocha Dias', '529.982.247-25', '1999-01-18', 'Feminino', $rj, 'Rua do Catete', '45', '', 'Catete', '22220-000', 'Rio de Janeiro', 'RJ', '(21) 98111-2020', 'fernanda.dias@email.com', 0, '', 5, 7, 3.0, 5.0],
            ['Ana Beatriz Moreira', '390.533.447-05', '1993-06-25', 'Feminino', $rj, 'Av. Atlântica', '2200', 'bl 2', 'Copacabana', '22021-000', 'Rio de Janeiro', 'RJ', '(21) 97766-3344', 'ana.moreira@email.com', 0, '', 14, 20, 7.0, 6.0],
            ['Rita Gomes Barbosa', '168.995.350-09', '1980-05-10', 'Feminino', $rj, 'Rua Voluntários da Pátria', '300', '', 'Botafogo', '22270-000', 'Rio de Janeiro', 'RJ', '(21) 96655-7788', 'rita.gomes@email.com', 0, '', 15, 22, 8.0, 7.0],
            ['Lucas Prado Tavares', '453.178.287-91', '1992-09-22', 'Masculino', $rj, 'Rua Haddock Lobo', '77', 'apto 12', 'Tijuca', '20260-131', 'Rio de Janeiro', 'RJ', '(21) 95544-9900', 'lucas.prado@email.com', 0, '', 15, 22, 8.0, 7.0],
            ['Paula Andrade Souza', '862.883.667-57', '1991-12-04', 'Feminino', $bh, 'Rua Sergipe', '1010', '', 'Savassi', '30130-171', 'Belo Horizonte', 'MG', '(31) 94433-1212', 'paula.andrade@email.com', 0, '', 18, 22, 7.0, 8.0],
            ['Roberto Dias Nogueira', '710.288.140-11', '1985-02-16', 'Masculino', $bh, 'Rua Pernambuco', '250', '', 'Funcionários', '30130-150', 'Belo Horizonte', 'MG', '(31) 93322-5566', 'roberto.dias@email.com', 0, '', 12, 18, 6.0, 7.0],
        ];
        $seq = 0; $primeiro = null;
        foreach ($dados as $d) {
            [$nome, $cpf, $nasc, $sexo, $loc, $rua, $num, $comp, $bairro, $cep, $cidade, $uf, $tel, $mail, $pcd, $defic, $a1, $a2, $n3, $n4] = $d;
            $cand = Candidato::create(['concurso_id' => $cid, 'inscricao' => '2026' . str_pad(++$seq, 6, '0', STR_PAD_LEFT), 'nome' => $nome, 'cpf' => $cpf,
                'nascimento' => $nasc, 'sexo' => $sexo, 'email' => $mail, 'telefone' => $tel, 'logradouro' => $rua, 'numero' => $num, 'complemento' => $comp,
                'bairro' => $bairro, 'cep' => $cep, 'cidade' => $cidade, 'uf' => $uf, 'cargo_id' => $cargo, 'localidade_id' => $loc, 'pcd' => $pcd,
                'deficiencia' => $defic, 'criado_em' => '2026-01-20 10:00:00']);
            if ($primeiro === null) $primeiro = $cand;
            if ($a1 === null) Aplicacao::salvar($p1, $cand, 'ausente', '');
            else Aplicacao::salvar($p1, $cand, 'presente', self::respostas($g1, $a1));
            Aplicacao::salvar($p2, $cand, 'presente', self::respostas($g2, $a2));
            Aplicacao::salvar($p3, $cand, 'presente', '');
            Aplicacao::salvar($p4, $cand, 'presente', '');
            Nota::salvar($p3, $cand, $n3);
            Nota::salvar($p4, $cand, $n4);
        }

        // ---- Locais de prova e alocação ----
        foreach ([$p1, $p2, $p3, $p4] as $pid) {
            $dt = Prova::find($pid)['data_prova'];
            LocalProva::create(['prova_id' => $pid, 'localidade_id' => $rj, 'local_nome' => 'Colégio Estadual Central', 'endereco' => 'Av. Presidente Vargas, 1000 — Centro — Rio de Janeiro/RJ', 'sala' => '101', 'capacidade' => 40, 'horario' => "$dt 08:00"]);
            LocalProva::create(['prova_id' => $pid, 'localidade_id' => $bh, 'local_nome' => 'Escola Estadual Afonso Pena', 'endereco' => 'Av. Afonso Pena, 500 — Centro — Belo Horizonte/MG', 'sala' => '201', 'capacidade' => 40, 'horario' => "$dt 08:00"]);
            Alocacao::alocar($pid);
        }

        // ---- Recurso em análise (CT08.1) e financeiro (bancos conveniados) ----
        Recurso::create(['candidato_id' => $primeiro, 'prova_id' => $p2, 'questao' => 21, 'situacao' => 'Em análise', 'criado_em' => '2026-03-16 09:30:00']);
        foreach ([['Banco A', '2026-01-12', 120], ['Banco A', '2026-01-25', 100], ['Banco A', '2026-02-08', 80], ['Banco B', '2026-01-20', 110], ['Banco B', '2026-02-10', 90]] as $b) {
            Pagamento::create(['concurso_id' => $cid, 'banco' => $b[0], 'data_pagamento' => $b[1], 'quantidade' => $b[2], 'valor_unitario' => 85]);
        }

        // ---- Correção inicial (para o site já ter resultados) ----
        Correcao::processar($cargo);

        // ---- 56 casos de teste do TCD ----
        $ct = [
            'UC01' => ['CT01.1' => 'Login com credenciais válidas do Supervisor', 'CT01.2' => 'Login com senha inválida', 'CT01.3' => 'Login com campo login em branco'],
            'UC02' => ['CT02.1' => 'Cadastrar concurso com dados válidos', 'CT02.2' => 'Vagas PcD maiores que vagas totais', 'CT02.3' => 'Término das inscrições anterior ao início',
                       'CT02.4' => 'Número do edital não informado', 'CT02.5' => 'Alterar a taxa de inscrição do concurso', 'CT02.6' => 'Cancelar o cadastro do concurso'],
            'UC03' => ['CT03.1' => 'Cadastrar prova objetiva válida', 'CT03.2' => 'Cadastrar prova prática sem faixa de questões', 'CT03.3' => 'Número final da questão menor que o inicial',
                       'CT03.4' => 'Percentual mínimo acima de 100', 'CT03.5' => 'Definir ordem de desempate', 'CT03.6' => 'Área de conhecimento não informada'],
            'UC04' => ['CT04.1' => 'Cadastrar candidato com dados válidos', 'CT04.2' => 'Cadastrar candidato no último dia permitido', 'CT04.3' => 'Cadastrar candidato após o prazo',
                       'CT04.4' => 'Cadastrar candidato com CPF inválido', 'CT04.5' => 'Candidato deficiente sem informar a deficiência', 'CT04.6' => 'Cadastrar candidato deficiente físico'],
            'UC05' => ['CT05.1' => 'Cadastrar local de prova válido', 'CT05.2' => 'Alocar candidatos com capacidade suficiente', 'CT05.3' => 'Cadastrar local sem informar a sala',
                       'CT05.4' => 'Alocar candidatos com capacidade insuficiente'],
            'UC06' => ['CT06.1' => 'Registrar candidato ausente', 'CT06.2' => 'Registrar gabarito de candidato presente', 'CT06.3' => 'Registrar alternativa inválida',
                       'CT06.4' => 'Registrar gabarito de candidato ausente', 'CT06.5' => 'Informar inscrição inexistente'],
            'UC07' => ['CT07.1' => 'Cadastrar gabarito oficial completo', 'CT07.2' => 'Corrigir prova de candidato aprovado', 'CT07.3' => 'Eliminar candidato pelo percentual mínimo da prova',
                       'CT07.4' => 'Eliminar candidato pelo percentual do conjunto', 'CT07.5' => 'Acesso ao gabarito oficial por perfil não autorizado', 'CT07.6' => 'Gabarito oficial incompleto'],
            'UC08' => ['CT08.1' => 'Cadastrar recurso válido', 'CT08.2' => 'Cadastrar recurso com questão fora da prova', 'CT08.3' => 'Deferir recurso com mudança de gabarito',
                       'CT08.4' => 'Anular questão', 'CT08.5' => 'Indeferir recurso'],
            'UC09' => ['CT09.1' => 'Cartão de confirmação antes da liberação', 'CT09.2' => 'Cartão de confirmação liberado', 'CT09.3' => 'Relação candidato/vaga liberada',
                       'CT09.4' => 'Lista de locais sem locais cadastrados', 'CT09.5' => 'Gabarito oficial no dia da última prova', 'CT09.6' => 'Gabarito oficial liberado',
                       'CT09.7' => 'Cartão com CPF/inscrição não encontrados'],
            'UC10' => ['CT10.1' => 'Consultar resultado parcial', 'CT10.2' => 'Consultar resultado final com classificação', 'CT10.3' => 'Desempate pela prova P2',
                       'CT10.4' => 'Desempate pelo candidato mais idoso', 'CT10.5' => 'Resultado final não processado'],
            'UC11' => ['CT11.1' => 'Gerar relatório financeiro', 'CT11.2' => 'Relatório acessado por perfil não autorizado', 'CT11.3' => 'Banco conveniado indisponível'],
        ];
        foreach ($ct as $uc => $lista) foreach ($lista as $codigo => $titulo) {
            CasoTeste::create(['codigo' => $codigo, 'uc' => $uc, 'titulo' => $titulo, 'status' => 'pendente', 'obs' => '']);
        }
    }
}

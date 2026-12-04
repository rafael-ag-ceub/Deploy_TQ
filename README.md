# SGCP — Sistema de Gestão de Concursos Públicos

Estudo de caso **AAG Seleções** · Grupo G-02 · Teste e Qualidade de Software (CEUB)

Aplicação web em **HTML + CSS + JavaScript** (interface) e **PHP + MySQL** (servidor e banco), organizada em **MVC**.
Implementa os casos de uso **UC01 a UC11** do Artefato 02 e traz os **56 casos de teste** dos Artefatos 05 e 06 num painel de acompanhamento.

---

## 1. Como rodar no XAMPP

1. Copie a pasta **`SGCP`** inteira para `C:\xampp\htdocs\`.
2. No *XAMPP Control Panel*, clique em **Start** no **Apache**. O **MySQL é opcional** (veja o item 2).
3. No navegador, abra: **http://localhost/SGCP/**
4. Na tela de login, clique em um dos perfis (por exemplo **Supervisor de Seleção**) ou digite qualquer login e senha.

> Se o Apache estiver em outra porta (por exemplo 8080), use `http://localhost:8080/SGCP/`.

## 2. Com ou sem banco de dados

O sistema decide sozinho, a cada acesso (`'driver' => 'auto'` em `config/config.php`):

| Situação | O que acontece | Aviso na barra lateral |
|---|---|---|
| **MySQL desligado** (ou não instalado) | Usa arquivos em `storage/data/*.json`. Tudo funciona igual. | *Modo demonstração (arquivos JSON)* |
| **MySQL ligado** (XAMPP: `root`, sem senha) | Cria o banco `sgcp` e as tabelas (`database/schema.sql`) e carrega os dados de exemplo. | *MySQL conectado* |

- Se o seu MySQL tem senha ou outro usuário, ajuste `db` em `config/config.php`.
- Os dois modos guardam dados separados: o que foi cadastrado no modo JSON não migra para o MySQL.
- Para forçar um modo: `'driver' => 'json'` ou `'driver' => 'mysql'`.

## 3. Modo livre × modo rígido

Em `config/config.php`:

- **`'regras_rigidas' => false` (padrão, modo livre):** nada bloqueia o uso. As regras do documento (campos obrigatórios, prazos de +5/+7/+1 dia, perfil exclusivo do Supervisor, CPF, vagas PcD maiores que o total, questão fora da faixa etc.) aparecem como **avisos amarelos** e o fluxo segue. Qualquer login entra.
- **`'regras_rigidas' => true`:** as regras bloqueiam, como nos casos de uso. Use para **executar os casos de teste**.

## 4. Acessos de teste

| Perfil | Login | Senha |
|---|---|---|
| Departamento de Seleção | `ds.teste` | `Sup@2026` |
| Departamento de Resultados | `dr.teste` | `Sup@2026` |
| Supervisor de Seleção | `supervisor.teste` | `Sup@2026` |

O perfil também pode ser trocado a qualquer momento no topo da tela. O **site do candidato** (UC09/UC10) é público: **http://localhost/SGCP/index.php?r=site/index**.

## 5. Ferramentas para testar

- **Data do sistema** (ícone de calendário no topo): simula as datas dos prazos (cadastro até +5 dias, documentos +7 dias, gabarito no dia seguinte à última prova). Há atalhos prontos para os cenários dos casos de teste.
- **Painel de casos de teste** (menu *Casos de teste*): os 56 casos, com status *passou / falhou / não executado* e observações, salvos na hora.
- **Restaurar massa de dados** (rodapé): apaga tudo e recarrega o Edital nº 01/2026 de exemplo.

## 6. Casos de uso → telas

| UC | Tela | Perfil |
|---|---|---|
| UC01 Efetuar login | Login | todos |
| UC02 Concursos, cargos e localidades (**CRUD**) | Concursos e cargos | Seleção |
| UC03 Provas, questões e desempate (**CRUD**) | Provas e desempate (arrastar critérios) | Seleção |
| UC04 Cadastrar candidato (**CRUD**) | Candidatos | Seleção |
| UC05 Locais de prova e alocação (**CRUD**) | Locais de prova | Seleção |
| UC06 Ausências e gabaritos | Ausências e gabaritos (cartão-resposta) | Resultados |
| UC07 Gabarito oficial e correção | Gabarito e correção | Supervisor |
| UC08 Recursos | Recursos (cadastro e julgamento) | Resultados / Supervisor |
| UC09 Documentos no site | Site: locais, candidato/vaga, cartão, gabarito | público |
| UC10 Resultados no site | Site: resultado parcial e final | público |
| UC11 Relatório financeiro | Relatório financeiro (bancos simulados) | Supervisor |

## 7. Dados de exemplo (para conferir os cálculos)

Edital nº 01/2026 — Companhia de Saneamento do Planalto (CSP), cargo *Analista de Sistemas*, 9 candidatos, provas P1 a P4.
Depois de **Executar correção**:

| Resultado | Candidato(a) |
|---|---|
| 1º ao 6º | Maria 87,0 · Paula 84,0 · Rita 82,0 · Lucas 82,0 · Ana 74,0 · Roberto 67,0 |
| Desempate | Rita fica à frente de Lucas (empate em 82,0, vence a mais idosa) |
| Eliminado na prova P1 | Carlos (15% < 20%) e João (ausente) |
| Eliminada pelo conjunto | Fernanda (28,6% < 30%) |
| Financeiro | Banco A 300 × R$ 85 = R$ 25.500 · Banco B 200 × R$ 85 = R$ 17.000 · **Total R$ 42.500,00** |

## 8. Estrutura (MVC)

```
SGCP/
├─ index.php            Front controller: index.php?r=controlador/acao
├─ config/config.php    driver, modo livre/rígido, dados do MySQL
├─ app/
│  ├─ core/             roteador, Controller, View, Model, Db, MysqlStore, JsonStore, Seeder
│  ├─ models/           regras de negócio e acesso a dados (Concurso, Prova, Candidato, Resultado...)
│  ├─ controllers/      um controller por módulo (Concurso, Prova, Candidato, Correcao...)
│  └─ views/            telas em PHP + layouts (admin, site, login)
├─ public/css, public/js  folha de estilos e comportamentos da interface
├─ database/schema.sql  esquema do MySQL (criado automaticamente)
└─ storage/data/        arquivos JSON do modo sem banco
```

## 9. Problemas comuns

- **A página abre mas aparece "Modo demonstração" com o MySQL ligado:** confira usuário e senha em `config/config.php` (passe o mouse sobre o aviso da barra lateral para ver o erro).
- **"Sem permissão de escrita em storage/data":** libere a escrita nessa pasta (no modo JSON o sistema grava ali).
- **Página em branco ou erro de PHP:** confirme que o Apache do XAMPP está ligado e que a pasta se chama `SGCP` dentro de `htdocs`.

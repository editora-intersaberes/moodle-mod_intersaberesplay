# Intersaberes Play

Plugin do tipo **atividade (mod)** para o Moodle.

##  Sobre o plugin

O **Intersaberes Play** permite adicionar, dentro de um curso no Moodle, uma atividade dedicada à divulgação de conteúdos da plataforma **Intersaberes Play**.

A atividade funciona como um ponto de integração e apresentação, permitindo que alunos e professores conheçam cursos e disciplinas disponíveis na plataforma.

Além disso, o plugin já acompanha um **curso e uma disciplina de exemplo**, possibilitando que administradores e professores testem o funcionamento imediatamente após a instalação.

##  Objetivo

Facilitar a divulgação e demonstração dos conteúdos da plataforma Intersaberes Play dentro do ambiente Moodle, incentivando a avaliação e possível adoção da solução completa.

##  Funcionalidades

- Criação de atividade "Intersaberes Play" dentro dos cursos
- Inclusão de conteúdo demonstrativo integrado à plataforma
- Disponibilização de curso e disciplina de exemplo para testes
- Interface simples para professores adicionarem a atividade

##  Instalação

1. Faça upload da pasta do plugin para o diretório: /mod/intersaberesplay
2. Acesse o Moodle como administrador
3. Acesse **Administração do site > Plugins**
4. Siga as instruções para concluir a instalação

##  Como usar

1. Acesse um curso no Moodle
2. Ative o modo de edição
3. Clique em **"Adicionar atividade ou recurso"**
4. Selecione **"Intersaberes Play"**
5. Configure conforme necessário e salve

##  Conteúdo de demonstração

Após a instalação, o plugin disponibiliza conteúdo de exemplo (curso e disciplina) para:

- Testar a funcionalidade
- Avaliar a experiência do usuário
- Demonstrar o potencial da plataforma Intersaberes Play

## Privacidade e dados enviados

Ao abrir uma atividade, o plugin envia uma solicitação HTTPS para
`play.intersaberes.com` para criar ou atualizar a conta do aluno na plataforma e
gerar o link de acesso ao conteúdo. O envio inclui o ID do usuário, nome completo
e e-mail do aluno; os IDs do curso e da atividade no Moodle; o ID institucional
da disciplina; a URL do site Moodle; o token de integração e o formato da
resposta. Nome e e-mail são usados para criar ou atualizar a conta no Intersaberes
Play. Os IDs do curso e da atividade são usados no
contexto do lançamento e no retorno/progresso ao Moodle.

Nas chamadas de consulta de cursos e disciplinas, o plugin envia o token e,
quando necessário, o identificador institucional do curso selecionado.

Quando a integração de notas consulta o peso máximo da prova, também envia os
identificadores institucionais do curso e da disciplina e o token.

Quando ainda não há token configurado, ao criar uma atividade o plugin também
registra automaticamente uma instituição de demonstração e envia o nome e a URL
do site Moodle, além do nome e e-mail de suporte configurados no Moodle, para
obter o token.

O nome de usuário do aluno, os nomes do curso e da atividade, o nome do site,
os contatos de suporte e a opção de nova aba não são necessários no lançamento
JSON e não são enviados nessa chamada.

Essa transferência de dados pessoais é declarada na API de Privacidade do Moodle.
A política de retenção e o tratamento posterior dos dados enviados são
responsabilidade do serviço externo.

## Comando para criar zip do plugin
´´´
    git archive --format=zip --output=plugin.zip --prefix=intersaberesplay/ HEAD

´´´

##  Autor

**Lucas Almeida Negromonte**

##  Versão

1.0.5


##  Licença

Este plugin é licenciado sob a GNU GPL v3 ou posterior, conforme exigido pelo Moodle.
Veja https://www.gnu.org/licenses/gpl-3.0.html

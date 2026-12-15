# Intersaberes Play

Plugin do tipo **atividade (mod)** para o Moodle.

##  Sobre o plugin

O **Intersaberes Play** permite adicionar, dentro de um curso no Moodle, uma atividade dedicada à divulgação de conteúdos da plataforma **Intersaberes Play**.

A atividade funciona como um ponto de integração e apresentação, permitindo que alunos e professores conheçam cursos e disciplinas disponíveis na plataforma.

O administrador pode registrar uma instituição de demonstração para que professores testem os conteúdos disponíveis.

Para usar o Intersaberes Play além da demonstração, a instituição precisa de um
contrato ou licença paga do serviço. Instituições que já possuem um plano do
Play podem usar o plugin para integrar o serviço ao seu Moodle.

##  Objetivo

Facilitar a divulgação e demonstração dos conteúdos da plataforma Intersaberes Play dentro do ambiente Moodle, incentivando a avaliação e possível adoção da solução completa.

##  Funcionalidades

- Criação de atividade "Intersaberes Play" dentro dos cursos
- Inclusão de conteúdo demonstrativo integrado à plataforma
- Disponibilização de curso e disciplina de exemplo para testes
- Interface simples para professores adicionarem a atividade

##  Instalação

O CI está configurado para testar as branches estáveis do Moodle 4.0 ao 5.3 e,
adicionalmente, a versão exata 4.2.1. Cada combinação de Moodle e PHP é testada
com PostgreSQL e MariaDB. O Moodle 4.0 é testado com PHP 7.3, 7.4 e 8.0; o
Moodle 4.5, com PHP 8.1, 8.2 e 8.3. As versões pontuais anteriores às disponíveis
nas branches estáveis não são testadas individualmente, exceto a 4.2.1.

O Moodle 5.3 também é testado com PHP 8.4. O teste com PHP 8.6 é experimental
e não bloqueia o CI: essa combinação ainda não tem suporte oficial do Moodle,
e o setup-php pode fornecer uma versão nightly do PHP. Atualmente, dependências
do Moodle impedem a instalação com PHP 8.6, antes da execução dos testes.

1. Faça upload da pasta do plugin para o diretório: /mod/intersaberesplay
2. Acesse o Moodle como administrador
3. Acesse **Administração do site > Plugins**
4. Siga as instruções para concluir a instalação
5. Nas configurações do Intersaberes Play, informe o token ou registre uma instituição de demonstração.

O serviço Play também precisa oferecer o lançamento JSON com `launch_url`.
Confirme que essa integração foi implantada no ambiente Play antes de atualizar
o plugin Moodle.

##  Como usar

1. Acesse um curso no Moodle
2. Ative o modo de edição
3. Clique em **"Adicionar atividade ou recurso"**
4. Selecione **"Intersaberes Play"**
5. Clique em **Buscar cursos e disciplinas no Intersaberes Play** (ou **Atualizar cursos e disciplinas**),
   selecione o conteúdo e salve.

Os campos **Curso** e **Disciplina** ficam ocultos até a primeira busca terminar com
sucesso e permanecem visíveis ao reabrir o formulário enquanto as listas estiverem
na sessão. Depois, digite parte do nome para pesquisar nas listas carregadas.
As disciplinas são filtradas pelo curso selecionado.
Cada solicitação ao Play para atualizar o catálogo tem limite de 10 segundos; se
falhar, o formulário exibe uma mensagem e permite tentar novamente.

Ao salvar a atividade, os nomes selecionados ficam registrados para exibição
mesmo após sair e entrar novamente. Ao editar uma atividade sem atualizar as
listas, a seleção já salva é mantida. Para registrar os nomes de atividades
antigas, busque as listas e salve a atividade uma vez.

## Notas das provas

Quando a integração de notas está configurada no Play e o serviço web
`core_grades_update_grades` está autorizado no Moodle, o Play envia os resultados
das provas diretamente ao boletim. Cada prova mantém a numeração de item já
utilizada pela integração, inclusive para clientes existentes.
Os nomes, limites de nota e resultados enviados ficam armazenados localmente no
boletim do Moodle.

Atualizar, duplicar ou restaurar uma atividade não consulta o Play para buscar
pesos de provas e não apaga as notas já recebidas. Novas atividades só recebem
itens de nota quando o Play envia os primeiros resultados; o plugin não inventa
uma nota máxima quando esses dados ainda não existem. Desfechos de aprendizagem
(`outcomes`) não são suportados.

O progresso das aulas continua disponível dentro do Play, mas não é enviado
como nota ao boletim. O Play deve ser atualizado para impedir que o percentual
sobrescreva uma nota de prova. Essa correção não altera os endpoints de envio
de notas nem renumera os itens existentes. Se uma nota já foi sobrescrita,
é necessário reenviá-la pela sincronização de notas do Play; atualizar o plugin
não recupera o valor anterior automaticamente.

##  Conteúdo de demonstração

Após o administrador registrar a instituição de demonstração, o Play disponibiliza conteúdo de exemplo para:

- Testar a funcionalidade
- Avaliar a experiência do usuário
- Demonstrar o potencial da plataforma Intersaberes Play

A demonstração gratuita inclui um curso com duas disciplinas e fica disponível
por um mês. Após esse período, o plano de demonstração expira e as aulas deixam
de estar disponíveis para visualização.

## Privacidade e dados enviados

Ao abrir uma atividade, o plugin envia uma solicitação HTTPS para
`play.intersaberes.com` para criar ou atualizar a conta do aluno na plataforma e
gerar o link de acesso ao conteúdo. O envio inclui o ID do usuário, nome completo
e e-mail do aluno; os IDs do curso e da atividade no Moodle; o ID institucional
da disciplina; a URL do site Moodle; o token de integração e o formato da
resposta. Nome e e-mail são usados para criar ou atualizar a conta no Intersaberes
Play. Os IDs do curso e da atividade são usados no
contexto do lançamento e no retorno/progresso ao Moodle.

Quando o professor solicita a busca de cursos e disciplinas, o plugin envia o
token ao Play e mantém as listas retornadas na sessão do usuário para a
configuração da atividade. Elas podem ser atualizadas pelo mesmo botão.
Somente os nomes do curso e da disciplina selecionados são salvos junto à
atividade, sem manter uma cópia permanente do catálogo completo.

Quando ainda não há token configurado, o administrador pode optar por registrar
uma instituição de demonstração. Após o aviso e a confirmação, são enviados o
nome e a URL do site Moodle e o nome e e-mail de suporte configurados no Moodle
para obter o token. Abrir o formulário da atividade não registra a instituição
nem consulta o Play automaticamente.

O nome de usuário do aluno, os nomes do curso e da atividade, o nome do site,
os contatos de suporte e a opção de nova aba não são necessários no lançamento
JSON e não são enviados nessa chamada.

Essa transferência de dados pessoais é declarada na API de Privacidade do Moodle.
A política de retenção e o tratamento posterior dos dados enviados são
responsabilidade do serviço externo.

## Comando para criar zip do plugin

O comando abaixo inclui somente os arquivos do commit `HEAD`. Alterações ainda
não commitadas e arquivos novos não rastreados não serão incluídos no ZIP.

```bash
git archive --format=zip --output=plugin.zip --prefix=intersaberesplay/ HEAD

python3 - <<'PY'
import os
import subprocess
import zipfile

files = subprocess.check_output(
    ['git', 'ls-files', '-co', '--exclude-standard', '-z']
).split(b'\0')

with zipfile.ZipFile('plugin.zip', 'w', zipfile.ZIP_DEFLATED) as archive:
    for name in filter(None, files):
        path = os.fsdecode(name)
        archive.write(path, 'intersaberesplay/' + path)
PY

```

##  Autor

**Lucas Almeida Negromonte**

##  Versão

1.0.6


##  Licença

Este plugin é licenciado sob a GNU GPL v3 ou posterior, conforme exigido pelo Moodle.
Veja https://www.gnu.org/licenses/gpl-3.0.html

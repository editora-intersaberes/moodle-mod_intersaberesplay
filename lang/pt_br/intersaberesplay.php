<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Language strings for the Intersaberes Play module (Brazilian Portuguese).
 *
 * @package    mod_intersaberesplay
 * @copyright  2026 Editora Intersaberes
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['backtosettings'] = 'Voltar às configurações do plugin';
$string['catalogempty'] = 'Nenhum curso ou disciplina foi retornado. Verifique o token e os conteúdos disponíveis no Intersaberes Play.';
$string['cataloginstruction'] = 'Clique no botão para atualizar as listas no Intersaberes Play. Após a primeira busca com sucesso, os campos de curso e disciplina ficam visíveis enquanto as listas estiverem disponíveis na sessão. Ao editar uma atividade, a seleção salva é mantida se você não atualizar as listas.';
$string['catalogloaded'] = 'Cursos e disciplinas carregados.';
$string['catalogloading'] = 'Buscando cursos e disciplinas…';
$string['catalogrequestfailed'] = 'Não foi possível atualizar o catálogo. Verifique o token de integração e tente novamente.';
$string['catalogselectionrequired'] = 'Busque os cursos e disciplinas no Intersaberes Play e selecione as duas opções antes de salvar.';
$string['curso'] = 'Curso';
$string['democonfirmation'] = 'Os dados serão enviados somente quando você confirmar o cadastro.';
$string['demodisclosure'] = 'Ao cadastrar uma instituição de demonstração, o nome e a URL do site Moodle e o nome e e-mail de suporte configurados são enviados ao Intersaberes Play.';
$string['demointro'] = 'Cadastre uma instituição de demonstração para obter um token de integração. A demonstração gratuita inclui um curso com duas disciplinas por um mês. Após esse período, as aulas deixam de estar disponíveis. O uso do Intersaberes Play além da demonstração exige contrato ou licença paga.';
$string['demoregistered'] = 'Instituição de demonstração cadastrada. Os cursos e disciplinas podem ser buscados ao configurar uma atividade.';
$string['demoregistrationfailed'] = 'Não foi possível cadastrar a instituição de demonstração. Verifique a conexão e tente novamente.';
$string['demotitle'] = 'Cadastrar instituição de demonstração';
$string['description'] = 'Descrição';
$string['disciplina'] = 'Disciplina';
$string['externalid'] = 'ID externo';
$string['gradeupdatefailed'] = 'Não foi possível atualizar os itens de nota do Intersaberes Play. Verifique se os itens estão bloqueados e tente novamente.';
$string['institutionmanagement'] = 'Integração Intersaberes Play';
$string['institutionmanagementdesc'] = 'Gerencie o cadastro de demonstração e consulte o estado da integração.';
$string['institutionmanagementlink'] = 'Abrir página de integração';
$string['integrationready'] = 'Token de integração configurado';
$string['integrationreadydesc'] = 'O token existente será mantido. Ao configurar uma atividade, busque os cursos e disciplinas disponíveis no Intersaberes Play.';
$string['intersaberesplayname'] = 'Nome da atividade';
$string['invalidlaunchresponse'] = 'O serviço Intersaberes Play retornou uma URL de acesso inválida.';
$string['launchrequestfailed'] = 'Não foi possível conectar ao serviço Intersaberes Play. Tente novamente mais tarde.';
$string['loadcatalog'] = 'Buscar cursos e disciplinas no Intersaberes Play';
$string['modulename'] = 'Intersaberes Play';
$string['modulename_help'] = 'O Intersaberes Play permite integrar conteúdos educacionais da Editora Intersaberes diretamente ao Moodle.

Funcionalidades:

* Acesso a conteúdos digitais.

* Integração com disciplinas.

* Registro de notas.

* Acompanhamento de atividades dos alunos.';
$string['modulename_link'] = 'mod/intersaberesplay/view';
$string['modulenameplural'] = 'Meus Sistemas';
$string['name'] = 'Nome';
$string['opcao'] = 'Aulas';
$string['openplayer'] = 'Abrir Intersaberes Play em uma nova aba';
$string['pluginname'] = 'Intersaberes Play';
$string['privacy:metadata'] = 'O plugin envia dados pessoais ao Intersaberes Play para criar ou atualizar o aluno e iniciar o conteúdo.';
$string['privacy:metadata:play'] = 'Dados enviados por HTTPS ao Intersaberes Play para criar ou atualizar o aluno e gerar o acesso ao conteúdo.';
$string['privacy:metadata:play:activity_id'] = 'Identificador da atividade no Moodle.';
$string['privacy:metadata:play:course_id'] = 'Identificador do curso no Moodle.';
$string['privacy:metadata:play:email'] = 'E-mail do aluno, usado para criar ou atualizar sua conta no Intersaberes Play.';
$string['privacy:metadata:play:id_curso_instituicao'] = 'ID institucional do curso usado na consulta de disciplinas.';
$string['privacy:metadata:play:id_curso_instituicao_listagem'] = 'ID institucional do curso enviado na consulta de disciplinas.';
$string['privacy:metadata:play:id_disciplina_instituicao'] = 'ID institucional da disciplina enviado no lançamento do conteúdo.';
$string['privacy:metadata:play:name'] = 'Nome completo do aluno, usado para criar ou atualizar sua conta no Intersaberes Play.';
$string['privacy:metadata:play:response_format'] = 'Formato solicitado para a resposta da API.';
$string['privacy:metadata:play:site'] = 'Nome do site Moodle, enviado apenas ao registrar a instituição de demonstração.';
$string['privacy:metadata:play:site_url'] = 'URL do site Moodle, enviada ao abrir conteúdo e ao registrar a instituição de demonstração.';
$string['privacy:metadata:play:support_email'] = 'E-mail de suporte do Moodle, enviado apenas ao registrar a instituição de demonstração.';
$string['privacy:metadata:play:support_name'] = 'Contato de suporte do Moodle, enviado apenas ao registrar a instituição de demonstração.';
$string['privacy:metadata:play:token'] = 'Token de integração configurado pelo administrador do site.';
$string['privacy:metadata:play:user_id'] = 'Identificador numérico da conta Moodle usado pelo serviço para reconhecer o aluno.';
$string['refreshcatalog'] = 'Atualizar cursos e disciplinas';
$string['registerdemo'] = 'Cadastrar demonstração e enviar os dados informados acima';
$string['savedselection'] = 'ID selecionado anteriormente: {$a}';
$string['select'] = 'Selecione...';
$string['targetblank'] = 'Abrir em nova aba';
$string['targetblank_label'] = 'Abrir o conteúdo em uma nova janela ou aba do navegador.';
$string['token'] = 'Token';
$string['token_desc'] = 'Informe o token de integração ou cadastre uma instituição de demonstração na página de integração.';
$string['tokenalreadyconfigured'] = 'Já existe um token de integração configurado; ele não será substituído.';
$string['tokenrequired'] = 'Nenhum token de integração está configurado. Peça ao administrador para informar um token ou cadastrar uma demonstração nas configurações do Intersaberes Play.';

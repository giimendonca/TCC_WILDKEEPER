<?php
require_once __DIR__ . '/../includes/csrf.php';
iniciarSessaoCsrf();
$feedbackCadastro = $_SESSION['feedback_cadastro'] ?? null;
unset($_SESSION['feedback_cadastro']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Instituição | WildKeeper</title>
    <link rel="stylesheet" href="../../assets/css/reset.css">
    <link rel="stylesheet" href="../../assets/css/global.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="../../assets/css/cadastro-instituicao.css">
</head>
<body>
    <?php include "../includes/header.php" ?>
    <main class="cadastro-instituicao">
        <section class="cadastro-card" id="formCadastro">
            <?php if (is_array($feedbackCadastro) && !empty($feedbackCadastro['mensagem'])): ?>
                <div class="alerta-formulario <?= ($feedbackCadastro['tipo'] ?? '') === 'sucesso' ? 'alerta-sucesso' : 'alerta-erro' ?>" role="alert">
                    <i class="fa-solid <?= ($feedbackCadastro['tipo'] ?? '') === 'sucesso' ? 'fa-circle-check' : 'fa-circle-exclamation' ?>"></i>
                    <span><?= htmlspecialchars($feedbackCadastro['mensagem'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            <?php endif; ?>
            <div class="cadastro-intro">
                <span class="cadastro-eyebrow"><i class="fa-solid fa-leaf"></i> WILKEEPER</span>
                <h1>Cadastro da instituição</h1>
                <p>Vamos preparar seu espaço no WildKeeper. Preencha as informações em algumas etapas.</p>
            </div>

            <div class="etapas-progresso" aria-label="Progresso do cadastro">
                <div class="etapa-indicador ativa" data-indicador="0"><span>1</span><small>Instituição</small></div>
                <div class="progresso-linha"><span></span></div>
                <div class="etapa-indicador" data-indicador="1"><span>2</span><small>Endereço</small></div>
                <div class="progresso-linha"><span></span></div>
                <div class="etapa-indicador" data-indicador="2"><span>3</span><small>Administrador</small></div>
            </div>

            <form action="salvar_instituicao.php" method="post" id="formularioInstituicao" novalidate>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, "UTF-8") ?>">

                <fieldset class="form-etapa ativa" data-etapa="0">
                    <div class="etapa-cabecalho">
                        <span class="etapa-numero">ETAPA 01</span>
                        <h2>Dados da instituição</h2>
                        <p>Conte um pouco sobre a instituição que será cadastrada.</p>
                    </div>
                    <div class="campos-grid">
                        <div class="campo campo-largo">
                            <label for="nome_instituicao">Nome da instituição <span>*</span></label>
                            <input type="text" name="nome_instituicao" id="nome_instituicao" maxlength="100" placeholder="Ex.: Instituto Vida Selvagem" autocomplete="organization" required>
                        </div>
                        <div class="campo">
                            <label for="cnpj">CNPJ <span>*</span></label>
                            <input type="text" name="cnpj" id="cnpj" maxlength="18" placeholder="00.000.000/0000-00" inputmode="numeric" required>
                        </div>
                        <div class="campo">
                            <label for="telefone_instituicao">Telefone <span>*</span></label>
                            <input type="tel" name="telefone_instituicao" id="telefone_instituicao" maxlength="15" placeholder="(00) 00000-0000" inputmode="tel" required>
                        </div>
                        <div class="campo campo-largo">
                            <label for="email_instituicao">E-mail institucional <span>*</span></label>
                            <input type="email" name="email_instituicao" id="email_instituicao" maxlength="100" placeholder="contato@instituicao.com.br" autocomplete="email" required>
                        </div>
                        <div class="campo campo-largo">
                            <label for="website">Website <small>(opcional)</small></label>
                            <input type="url" name="website" id="website" maxlength="255" placeholder="https://www.instituicao.com.br">
                            <small>Se a instituição tiver um site, informe o endereço completo, incluindo https://</small>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="form-etapa" data-etapa="1" hidden>
                    <div class="etapa-cabecalho">
                        <span class="etapa-numero">ETAPA 02</span>
                        <h2>Endereço da instituição</h2>
                        <p>Informe o CEP para localizar o endereço automaticamente.</p>
                    </div>
                    <div class="busca-cep">
                        <div class="campo">
                            <label for="cep">CEP <span>*</span></label>
                            <input type="text" name="cep" id="cep" maxlength="9" placeholder="00000-000" inputmode="numeric" autocomplete="postal-code" required>
                        </div>
                        <p id="mensagemCep" class="mensagem-cep" role="status" aria-live="polite">Digite os oito números do CEP para buscar o endereço.</p>
                    </div>
                    <div class="campos-grid">
                        <div class="campo campo-largo">
                            <label for="rua">Rua / Logradouro <span>*</span></label>
                            <input type="text" name="rua" id="rua" maxlength="150" placeholder="Nome da rua" autocomplete="address-line1" required>
                        </div>
                        <div class="campo">
                            <label for="numero">Número <span>*</span></label>
                            <input type="text" name="numero" id="numero" maxlength="20" placeholder="Número" required>
                        </div>
                        <div class="campo">
                            <label for="bairro">Bairro <span>*</span></label>
                            <input type="text" name="bairro" id="bairro" maxlength="80" placeholder="Bairro" autocomplete="address-level3" required>
                        </div>
                        <div class="campo">
                            <label for="cidade">Cidade <span>*</span></label>
                            <input type="text" name="cidade" id="cidade" maxlength="80" placeholder="Cidade" autocomplete="address-level2" required>
                        </div>
                        <div class="campo">
                            <label for="estado">Estado (UF) <span>*</span></label>
                            <input type="text" name="estado" id="estado" maxlength="2" placeholder="SP" autocomplete="address-level1" required>
                        </div>
                    </div>
                </fieldset>

                <fieldset class="form-etapa" data-etapa="2" hidden>
                    <div class="etapa-cabecalho">
                        <span class="etapa-numero">ETAPA 03</span>
                        <h2>Dados do administrador</h2>
                        <p>Esta pessoa será responsável pelo primeiro acesso e gerenciamento da instituição.</p>
                    </div>
                    <div class="campos-grid">
                        <div class="campo campo-largo">
                            <label for="nome_adm">Nome completo <span>*</span></label>
                            <input type="text" name="nome_adm" id="nome_adm" maxlength="100" placeholder="Nome do administrador" autocomplete="name" required>
                        </div>
                        <div class="campo">
                            <label for="cpf">CPF <span>*</span></label>
                            <input type="text" name="cpf" id="cpf" maxlength="14" placeholder="000.000.000-00" inputmode="numeric" required>
                        </div>
                        <div class="campo">
                            <label for="telefone_adm">Telefone <span>*</span></label>
                            <input type="tel" name="telefone_adm" id="telefone_adm" maxlength="15" placeholder="(00) 00000-0000" inputmode="tel" required>
                        </div>
                        <div class="campo campo-largo">
                            <label for="email_adm">E-mail <span>*</span></label>
                            <input type="email" name="email_adm" id="email_adm" maxlength="100" placeholder="administrador@email.com" autocomplete="email" required>
                        </div>
                        <div class="campo">
                            <label for="data_nascimento">Data de nascimento <span>*</span></label>
                            <input type="date" name="data_nascimento" id="data_nascimento" autocomplete="bday" required>
                        </div>
                        <div class="campo">
                            <label for="genero">Gênero <span>*</span></label>
                            <select name="genero" id="genero" required>
                                <option value="">Selecione...</option>
                                <option value="Masculino">Masculino</option>
                                <option value="Feminino">Feminino</option>
                                <option value="Não-binário">Não-binário</option>
                                <option value="Outro">Outro</option>
                                <option value="Prefiro não informar">Prefiro não informar</option>
                            </select>
                        </div>
                        <div class="campo">
                            <label for="senha">Senha <span>*</span></label>
                            <input type="password" name="senha" id="senha" minlength="6" placeholder="Mínimo de 6 caracteres" autocomplete="new-password" required>
                        </div>
                        <div class="campo">
                            <label for="confirmar_senha">Confirmar senha <span>*</span></label>
                            <input type="password" name="confirmar_senha" id="confirmar_senha" minlength="6" placeholder="Digite a senha novamente" autocomplete="new-password" required>
                            <small id="mensagemSenha" class="mensagem-senha" aria-live="polite"></small>
                        </div>
                    </div>
                    <label class="aceite-container" for="aceite">
                        <input type="checkbox" id="aceite" name="aceite" required>
                        <span>Confirmo que sou responsável pela instituição e autorizo o cadastro dos dados informados.</span>
                    </label>
                </fieldset>

                <div class="navegacao-etapas">
                    <button type="button" class="botao-voltar" id="botaoVoltar" hidden><i class="fa-solid fa-arrow-left"></i> Voltar</button>
                    <span class="etapas-ajuda">Campos com <strong>*</strong> são obrigatórios.</span>
                    <button type="button" class="botao-proximo" id="botaoProximo">Próxima etapa <i class="fa-solid fa-arrow-right"></i></button>
                    <button type="submit" class="botao-cadastrar" id="botaoCadastrar" hidden>Cadastrar instituição <i class="fa-solid fa-check"></i></button>
                </div>
                <p class="cadastro-seguranca"><i class="fa-solid fa-shield-halved"></i> Seus dados são utilizados somente para configurar o acesso à instituição.</p>
            </form>
        </section>
    </main>
    <?php include "../includes/footer.php" ?>
    <script src="../../assets/js/navbar.js"></script>
    <script src="../../assets/js/cadastro-instituicao.js"></script>
</body>
</html>
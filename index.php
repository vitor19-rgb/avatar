<?php
include 'conexao.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Alunos | Etec</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div id="landingPage">
        <div class="landing-box animated-element">
            <div class="landing-logos animated-element">
                <img src="https://www.itapetininga.sp.gov.br/admin/globalarq/noticia/noticia/651_366/62a825704cb31eeacfa3ee3a4ab2d9fe.jpg"
                    alt="Logo Etec" class="logo-landing">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRGG9M-zFaRmgPaE2FFY3MGwZ03edte7K_hpA&s"
                    alt="Logo Centro Paula Souza" class="logo-landing logo-cps">
            </div>
            <p class="landing-texto animated-element">
                Bem-vindo ao Sistema de Gestão de Alunos.<br>
                Cadastre, consulte e remova alunos da Etec.
            </p>
            <button id="btnAcessarSistema" class="landing-botao animated-element">Acessar o Sistema</button>
        </div>
    </div>


    <div class="container">

        <div class="container-header">
            <img src="https://www.itapetininga.sp.gov.br/admin/globalarq/noticia/noticia/651_366/62a825704cb31eeacfa3ee3a4ab2d9fe.jpg"
                alt="Logo Etec" class="logo-container">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRGG9M-zFaRmgPaE2FFY3MGwZ03edte7K_hpA&s"
                alt="Logo Centro Paula Souza" class="logo-container logo-cps">
        </div>

        <h1>Cadastro de Alunos</h1>
        <div class="usuario">
            <h3>Cadastrar Aluno</h3>
            <img src="https://images.icon-icons.com/2483/PNG/512/users_icon_149850.png" alt="Ícone de Aluno">
        </div>
        <form id="cadastroForm" enctype="multipart/data">
            <div class="form-group">
                <label for="nome">Nome do Aluno:</label>
                <input type="text" id="nome" name="nome" required placeholder="Digite o nome completo">
            </div>
            <div class="form-group">
                <label for="email">E-mail Institucional:</label>
                <input type="email" id="email" name="email" required placeholder="exemplo@etec.sp.gov.br">
            </div>
            <div class="form-group">
                <label for="avatar">Foto de Perfil:</label>
                <input type="file" id="avatar" name="avatar" accept="image/*">
            </div>
            <button type="submit">Cadastrar Aluno</button>
            <p id="mensagem" class="mensagem"></p>
        </form>

        <h2>Alunos Cadastrados</h2>
        <div id="listaUsuarios" class="lista-usuarios">
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', () => {


        const landingPage = document.getElementById('landingPage');
        const btnAcessar = document.getElementById('btnAcessarSistema');
        const mainContainer = document.querySelector('.container');

        btnAcessar.addEventListener('click', () => {
            landingPage.classList.add('fade-out');

            landingPage.addEventListener('transitionend', () => {
                landingPage.style.display = 'none';
                mainContainer.style.display = 'block';
                mainContainer.classList.add('fade-in');
                carregarUsuarios();
            }, {
                once: true
            });
        });


        const form = document.getElementById('cadastroForm');
        const mensagem = document.getElementById('mensagem');
        const listaAlunos = document.getElementById('listaUsuarios');

        function carregarUsuarios() {
            fetch('listar_usuarios.php')
                .then(response => response.json())
                .then(data => {
                    listaAlunos.innerHTML = '';
                    if (data.success && data.data.length > 0) {
                        data.data.forEach(usuario => {
                            const userDiv = document.createElement('div');
                            userDiv.classList.add('usuario-card');

                            const avatarUrl = usuario.avatar ? usuario.avatar :
                                'https://via.placeholder.com/60/9C27B0/FFFFFF?text=AV';

                            userDiv.innerHTML = `
                                    <img src="${avatarUrl}" alt="Avatar de ${usuario.nome}" class="avatar">
                                    <div class="info">
                                        <h3>${usuario.nome}</h3>
                                        <p>${usuario.email}</p>
                                    </div>
                                    <button class="btn-excluir" data-id="${usuario.id}">Excluir</button>
                                `;
                            listaAlunos.appendChild(userDiv);
                        });

                        document.querySelectorAll('.btn-excluir').forEach(button => {
                            button.addEventListener('click', function() {
                                const userId = this.getAttribute('data-id');
                                if (confirm(
                                        'Tem certeza que deseja excluir este aluno?')) {
                                    excluirUsuario(userId);
                                }
                            });
                        });
                    } else {
                        listaAlunos.innerHTML = '<p>Nenhum aluno cadastrado.</p>';
                    }
                })
                .catch(error => {
                    console.error('Erro ao carregar alunos:', error);
                    listaAlunos.innerHTML =
                        '<p class="mensagem error">Erro ao carregar a lista de alunos.</p>';
                });
        }

        function excluirUsuario(id) {
            mensagem.textContent = 'Excluindo aluno...';
            mensagem.className = 'mensagem info';

            fetch('excluir_usuario.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id: id
                    })
                })
                .then(response => response.json())
                .then(data => {
                    mensagem.textContent = data.message;
                    if (data.success) {
                        mensagem.className = 'mensagem success';
                        carregarUsuarios();
                    } else {
                        mensagem.className = 'mensagem error';
                    }
                })
                .catch(error => {
                    console.error('Erro na exclusão:', error);
                    mensagem.textContent = 'Erro de comunicação com o servidor ao excluir.';
                    mensagem.className = 'mensagem error';
                });
        }

        form.addEventListener('submit', function(e) {
            e.preventDefault();
            mensagem.textContent = 'Cadastrando aluno...';
            mensagem.className = 'mensagem info';

            const formData = new FormData(this);

            fetch('inserir_usuario.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    mensagem.textContent = data.message;
                    if (data.success) {
                        mensagem.className = 'mensagem success';
                        form.reset();
                        carregarUsuarios();
                    } else {
                        mensagem.className = 'mensagem error';
                    }
                })
                .catch(error => {
                    console.error('Erro no cadastro:', error);
                    mensagem.textContent = 'Erro de comunicação com o servidor.';
                    mensagem.className = 'mensagem error';
                });
        });

    });
    </script>
</body>

</html>
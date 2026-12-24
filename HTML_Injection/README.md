<div align="center">
  <h1>HTML Injection</h1>
</div>

Vulnerabilidade que permite a injeção de código HTML arbitrário em paginas web, servindo de porta para multiplos ataques, incluindo XSS, phising e defacement.

Ocorre quando a entrada do usuário que não foi devidamente sanitizada, é posteriormente refletida e renderizada na pagina.

Diferente do XSS, seu foco é manipular a estrutura HTML com intuito de enganar usuarios, redirecionar trafego ou servir de vetor inicial para outros ataques.


<div align="center">
  <br>
  <img src="https://cdn.acunetix.com/wp-content/uploads/2020/01/11111323/html-injection-910x478.png" alt="Imagem de HTML Injection" width=850 height=400>
  <br>
</div>
<div align="center">
  <br>
  <h2>Tipos de HTML Injection</h2>
</div>


- ### Refletido:
Ocorre quando o payload é imediatamente refletido na página, porem assim que a página for recarregada, o mesmo não se mantem, ou seja, não é presistente.


- ### Armazenado:
Ocorre quando o payload fica armazenado junto do código da página, ou então direto na banco de dados da aplicação, posteriormente sendo distribuido aos usuarios que requisitarem, mesmo que não intencionalmente.

Cria a persistência no payload na página, sendo visivel por qualquer um que acesse a mesma página, sem interferência direta do atacante.


- ### DOM-Based:
Ocorre especificamente quando o payload inserido é carregado na página através da manipulação do DOM.

Surge principalmente através de funções JavaScript como innerHTML, document.write(), insertAdjacentHTML(), DOMParser.parseFromString()...

são funções que interpretam strings como HTML e inserem o conteúdo na página.


<div align="center">
  <br>
  <h2>Pontos de Exploração</h2>
  <br>
</div>


Pode ser encontrado em qualquer ponto de entrada de dados para o usúario, incluso inputs simples de nome, até entradas de aqruivos de imagens.

Segue alguns exemplos a explorar:

- Campos de buscas
- Formularios de Feedback / Comentarios
- Perfil de Usúario (nome / bio)
- Parâmetros URL refletidos na página
- Mensagem de erro
- Upload de arquivos
- Templates de email


<div align="center">
  <h2>Laboratório 1</h2>
</div>
<div align="center">
  <img src="./lab01/imagens/lab_vuln1_deslogado.png" height=500 width=400>
  <img src="./lab01/imagens/lab_vuln1_logado.png" height=500 width=400>
  <br><br>
</div>

Este é um mini laboratório vulnerável, epecificamente de DOM-Based HTML Injection. Em seu código, o nome de usuário é pego do campo de entrada na tela de login e refletido na página pós-login.

No código da página, temos um JavaScript que faz a incorporação HTML não sanitizada através da função innerHTML:
```javascript
var secundario = document.createElement("div");
secundario.classList.add("formulario");

secundario.innerHTML = `
  <h2>Seja bem vindo!</h2>
	<p>Voce esta logado como usuario:</p>
	<p>${document.querySelector("#_user").value}</p>
	`;

principal.appendChild(secundario);
```

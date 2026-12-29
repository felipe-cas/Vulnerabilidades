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
	<br>
	<h2>Métodos de mitigiação</h2>
	<br>
</div>


Podemos mitigar essa vulnerabilidade utilizando do varios métodos, boas praticas e até tecnologias que nativamente atuam em oposição aos possiveis ataques.

<div align ="center">


|                Método                	|             Descrição            	|
|:------------------------------------:	|:--------------------------------:	|
|             HTML Encoding            	|       &lt, &gt, &amp, &quot      	|
|     Template Engine Auto-escaping    	|        React, Angular, Vue       	|
| Não confiar em entradas dos Usuários 	|            Fundamental           	|
|         Content-Type adequado        	| defult-src, script-src, base-url 	|

<br><br>
</div>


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

Como teste, utilizaremos um payload simples, apenas para testar como a página lida com a entrada de usuário (apesar de saber que é vulnerável).


<div align="center">
	<img src="./lab01/imagens/injecao_payload1.png" height=500 width=400>
	<img src="./lab01/imagens/resultado_payload1.png" height=500 width=400>
	<br><br>
</div>


Perceba que o payload utilizado foi interpretado e renderizado na página após o login, se verifcarmos o código da página, podemos notar que o payload foi incorporado, e agora faz parte da página.


>Aviso: Como esse exemplo expecífico não é armazenado, ao recarregar a página, o payload é perdido, porém pode ocorrer de você encontrar um login com essa vulnerabilidade, que provavelmente será armazendado, pois ficara salvo como seu nome de usuário.


<div align="center">
	<img src="./lab01/imagens/fonte_payload1.png" height=500 width=400>
	<br><br>
</div>


Comprovada a vulnerabilidade, vamos testar um payload mas complexo. Neste exemplo, criei um payload de phishing que sobreescreve a página inteira com outra página estruturalmente identica, e uma função JS no botão de retornar.

```html
<div
   style="
      position: absolute;
      top: 0;
      left: 0;
      height: 100vh;
      width: 100vw;
      background-color: white;
      z-index: 9999;
      display: flex;
      justify-content: center;
      align-items: center;
   "
>
   <div
      style="
         height: 50%;
         width: 30%;
         border: 2px solid #ccc;
         border-radius: 10px;
         display: flex;
         flex-flow: column nowrap;
         gap: 20px;
         justify-content: center;
         align-items: center;
      "
   >
      <h2 style="padding: 10px">Acesso Negado</h2>
      <p>Usuario e senha Inválidos</p>
      <button
         style="
            height: 15%;
            width: 40%;
            border: 1px solid darkgrey;
            border-radius: 5px;
            cursor: pointer;
         "
         onclick="alert(1)"
      >
         Voltar
      </button>
   </div>
</div>

```

<div align="center">
	<img src="./lab01/imagens/resultado_payload_phishing1.png" height=500 width=400>
	<img src="./lab01/imagens/resultado_payload_phishing2.png" height=500 width=400>
	<br><br>
</div>


<div align="center">
	<h2>Mitigação 1 - Lab 01</h2>
</div>

Para esse laboratório, utilizaremos o método de mitigação de HTML Encode. Este método implica em substituir caracteres especiais (principalmente as utilizadas para gerar payloads), por entidades HTML, antes de processar e renderizar na tela.

> Entidades HTML são como pontos de substituição no código, onde ele aparecer, será interpretado pelo navegador e renderizado como seu "valor" atribuido.


<div align="center">
<br>


| Entidade | Atribuição |
|:--------:|:----------:|
|     &    |    &amp    |
|     "    |    &quot   |
|     '    |    &apos   |
|     <    |     &lt    |
|     >    |     &gt    |

***Baseado na função "htmlspecialchars()" do PHP***


<br>
</div>


No código da página, foi adicionado uma função JS que realiza a subitituição desses caracteres, baseado na função original do PHP "htmlspecialchars".

```javascript
function htmlSpecialChars(input) {
	return input
		.replace(/\&/g, "\&amp")
		.replace(/\"/g, "\&quot")
		.replace(/\'/g, "\&apos")
		.replace(/\</g, "\&lt")
		.replace(/\>/g, "\&gt");
}
				
var secundario = document.createElement("div");
	secundario.classList.add("formulario");

	secundario.innerHTML = `
		<h2>Seja bem vindo!</h2>
		<p>Voce esta logado como usuario:</p>
		<p>${htmlSpecialChars(document.querySelector("#_user").value)}</p>
		`;

	principal.appendChild(secundario);
```

<div align="center">
	<br>
	<img src="./lab01/imagens/resultado1_mitigação1.png" height=500 width=400>
	<br><br>
</div>


Observando a imagem, pode perceber que o payload simples para teste, não surtiu qualquer tipo de efeito na página, indicando que a função incrementada entrou em vigor, subtistituindo os caracteres especiais, por suas respectivas entidades



<div align="center">
	<h2>Mitigação 2 - Lab 01</h2>
</div>


Um segundo método de mitigação, ja "nativo" do HTML, é também considerado uma boa prática para se utilizar durante a criação da página. Vamos utilizar a função **innerText** no lugar de **innerHTML** no momento de incrementar a entrada de volta á página.

O **innerText** funciona de maneira a não interpretar qualquer dado que receber, em especial, nossa entrada de usuário da página, e transformá-la em uma string pura, antes de efetivamente incrementar á página.

Essa função por si só ja ibine qualquer vulnerabilidade de HTML Injection que o atacante possa explorar.

```javascript
formulario.style.display = "none";

var secundario = document.createElement("div");
secundario.classList.add("formulario");

var titulo = document.createElement("h2");
titulo.innerText = "Seja bem vindo!";

var mensagem = document.createElement("p");
mensagem.innerText = "Você esta logado como usuario:";

var usuario = document.createElement("p");
usuario.innerText = document.querySelector("#_user").value;

secundario.append(titulo, mensagem, usuario);

principal.appendChild(secundario);
```


<div align="center">
	<br>
	<img src="./lab01/imagens/resultado1_mitigação1.png" height=500 width=400>
	<br><br>


***Pode notar que obtivemos o mesmo resultado, e a vulnerabilidade foi mitigada.***

<br><br>
</div>

<div align="center">
  <h2>Laboratório 2</h2>
</div>


Para o segundo laboratório, temos a mesma aplicação, porém utiliza do PHP para tratar os dados.

```php
<div class="divPrincipal" id="_logado">
	<h2>Seja bem vindo!</h2>
	<div class="formulario">
		<p>Voce esta logado como usuario:</p>
		<p><?=$_GET["user"] ?? ""?></p>
		<button type="button" id="_btnSair">Sair</button>
	</div>
</div>
```


<div align="center">
	<br>
	<img src="./lab01/imagens/resultado_payload1.png" height=500 width=400>
	<br><br>


***Por ser a mesma aplicação, já pulei para a parte de teste do payload***


</div>


Analisando o código, podemos notar que a vulnerabilidade surgi no momento em que capturamos a entrada do usuário e adicionamos diretamente a página, sem qualquer tipo de validação!
```php
<p><?=$_GET["user"] ?? ""?></p>
```


<div align="center">
	<br>
	<h2>Mitigação Lab 02</h2>
</div>


Para esse laboratório, também utilizaremos do método de HTML Encode, porém, de forma nativa do PHP. Observe a simplicidade da incrementação.

```php
<div class="divPrincipal" id="_logado">
	<h2>Seja bem vindo!</h2>
	<div class="formulario">
		<p>Voce esta logado como usuario:</p>
		<p><?=htmlspecialchars($_GET["user"] ?? "")?></p>
		<button type="button" id="_btnSair">Sair</button>
	</div>
</div>
```


<div align="center">
	<br>
	<img src="./lab01/imagens/resultado1_mitigação1.png" height=500 width=400>
	<br><br>


***Apenas adicionamos a função, e a mesma se encarga da substituição***


</div>
<br><br>

<div align="center">
	<h2>Referências</h2>
	<br>
</div>


- [BibliaDoPentestBR](https://github.com/morteerror404/BibliaDoPentestBR/blob/main/1%20-%20TECNICAS/WEB/2%20-%20Front-End/Manipulacao/HTML%20Injection.md)
- [PHP htmlspecialchars](https://www.php.net/manual/en/function.htmlspecialchars.php)
- [HTML Injection Medium](https://medium.com/@anshkamra00/html-injection-explained-941c7412f488)

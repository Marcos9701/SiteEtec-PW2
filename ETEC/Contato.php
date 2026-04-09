<?php
$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mensagem = "Mensagem enviada com sucesso!";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contato - ETEC</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',sans-serif}

body{
background:#f4f4f4;
display:flex;
flex-direction:column;
min-height:100vh;
}

/* HEADER */
header{
background:#b20000;
color:#fff;
padding:15px 25px;
display:flex;
justify-content:space-between;
align-items:center;
position:relative;
}

header h1{font-size:20px}

/* MENU */
nav ul{
list-style:none;
display:flex;
}

nav ul li{
margin-left:20px;
}

nav ul li a{
color:#fff;
text-decoration:none;
}

/* HAMBURGUER */
.menu-toggle{
display:none;
font-size:24px;
cursor:pointer;
}

/* RESPONSIVO */
@media(max-width:768px){
.menu-toggle{display:block;}

nav ul{
display:none;
flex-direction:column;
background:#b20000;
position:absolute;
top:60px;
right:0;
width:200px;
border-radius:0 0 0 10px;
}

nav ul.active{display:flex;}

nav ul li{margin:15px;}
}

/* CONTEÚDO */
.main{
flex:1;
display:flex;
justify-content:center;
align-items:center;
padding:40px 20px;
}

/* CARD */
.container{
background:#fff;
padding:30px;
border-radius:12px;
box-shadow:0 5px 20px rgba(0,0,0,0.2);
width:100%;
max-width:500px;
}

/* TÍTULO */
h2{
text-align:center;
margin-bottom:20px;
}

/* INPUTS */
input, textarea{
width:100%;
padding:10px;
margin:10px 0;
border:1px solid #ccc;
border-radius:6px;
}

textarea{
resize:none;
height:120px;
}

input:focus, textarea:focus{
border-color:#b20000;
outline:none;
}

/* BOTÃO */
button{
width:100%;
padding:12px;
background:#b20000;
color:#fff;
border:none;
border-radius:6px;
cursor:pointer;
margin-top:10px;
}

button:hover{
background:#8e0000;
}

/* FOOTER */
footer{
background:#111;
color:#fff;
text-align:center;
padding:20px;
}

/* POPUP */
.popup{
position:fixed;
top:50%;
left:50%;
transform:translate(-50%,-50%);
background:#fff;
padding:25px 30px;
border-radius:10px;
box-shadow:0 5px 20px rgba(0,0,0,0.3);
display:none;
text-align:center;
}

.popup.active{display:block}
</style>
</head>

<body>

<!-- HEADER -->
<header>
    <h1>ETEC Escola Técnica</h1>

    <span class="menu-toggle" onclick="toggleMenu()">☰</span>

    <nav>
        <ul id="menu">
            <li><a href="Home.php">Home</a></li>
            <li><a href="Sobre.php">Sobre</a></li>
            <li><a href="Cursos.php">Cursos</a></li>
            <li><a href="Gestão.php">Gestão</a></li>
            <li><a href="Cadastro.php">Cadastro</a></li>
        </ul>
    </nav>
</header>

<!-- CONTEÚDO -->
<div class="main">
<div class="container">

<h2>Fale Conosco</h2>

<form method="POST">
<input type="text" name="nome" placeholder="Seu nome" required>
<input type="email" name="email" placeholder="Seu email" required>
<input type="text" name="assunto" placeholder="Assunto" required>

<textarea name="mensagem" placeholder="Digite sua mensagem..." required></textarea>

<button type="submit">Enviar Mensagem</button>
</form>

</div>
</div>

<!-- FOOTER -->
<footer>
<p>© <?php echo date('Y'); ?> ETEC - Todos os direitos reservados</p>
</footer>

<!-- POPUP -->
<div class="popup" id="popup">
<p><?php echo $mensagem; ?></p>
<button onclick="fecharPopup()">OK</button>
</div>

<script>
function toggleMenu(){
document.getElementById("menu").classList.toggle("active");
}

function fecharPopup(){
document.getElementById('popup').classList.remove('active');
}

// MOSTRAR POPUP
<?php if($mensagem != ""){ ?>
document.getElementById('popup').classList.add('active');
<?php } ?>
</script>

</body>
</html>
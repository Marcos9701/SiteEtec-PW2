<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Gestão - ETEC Zona Leste</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial, sans-serif;}

body{background:#f5f5f5;}

header{
    background:#c40000;
    color:white;
    padding:15px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{font-size:20px;font-weight:bold;}

.menu-toggle{
    font-size:25px;
    cursor:pointer;
    display:block;
}

nav{
    position:fixed;
    top:0;
    left:-250px;
    width:250px;
    height:100%;
    background:#900000;
    transition:0.3s;
    padding-top:60px;
}

nav a{
    display:block;
    color:white;
    padding:15px;
    text-decoration:none;
}

nav a:hover{background:#c40000;}

nav.active{left:0;}

.container{padding:20px;}

.card{
    background:white;
    padding:20px;
    border-radius:12px;
    margin-bottom:20px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

h2{color:#c40000;margin-bottom:10px;}

input{
    width:100%;
    padding:10px;
    margin-bottom:10px;
    border:1px solid #ccc;
    border-radius:5px;
}

button{
    background:#c40000;
    color:white;
    border:none;
    padding:10px;
    border-radius:5px;
    cursor:pointer;
}

button:hover{background:#900000;}

.lista p{
    background:#eee;
    padding:10px;
    border-radius:5px;
    margin-bottom:5px;
}
</style>
</head>
<body>

<header>
    <div class="logo">ETEC Zona Leste</div>
    <div class="menu-toggle" onclick="toggleMenu()">☰</div>
</header>

<nav id="menu">
<li><a href="Home.php">Home</a></li>
<li><a href="Sobre.php">Sobre</a></li>
<li><a href="Cursos.php">Cursos</a></li>
<li><a href="Contato.php">Contato</a></li>
<li><a href="Cadastro.php">Cadastro</a></li>
</nav>

<div class="container">

<div class="card">
    <h2>Cadastrar Aluno</h2>
    <form method="POST">
        <input type="text" name="nome" placeholder="Nome" required>
        <input type="text" name="curso" placeholder="Curso" required>
        <button type="submit" name="cadastrar">Cadastrar</button>
    </form>
</div>

<div class="card">
    <h2>Lista de Alunos</h2>
    <div class="lista">

<?php
$arquivo = "alunos.txt";

if(isset($_POST['cadastrar'])){
    $nome = htmlspecialchars(trim($_POST['nome']));
    $curso = htmlspecialchars(trim($_POST['curso']));

    if(!empty($nome) && !empty($curso)){
        $dados = "$nome - $curso" . PHP_EOL;
        file_put_contents($arquivo, $dados, FILE_APPEND);
        echo "<script>alert('Aluno cadastrado com sucesso!');</script>";
    }
}

if(file_exists($arquivo)){
    $linhas = file($arquivo, FILE_IGNORE_NEW_LINES);
    $cursos = [];

    foreach($linhas as $linha){
        list($nomeAluno, $cursoAluno) = explode(' - ', $linha);
        $cursos[$cursoAluno][] = $nomeAluno;
    }

    foreach($cursos as $curso => $alunos){
        echo "<h3 style='color:#900000;margin-top:10px;'>$curso</h3>";
        foreach($alunos as $aluno){
            echo "<p>$aluno</p>";
        }
    }
}else{
    echo "<p>Nenhum aluno cadastrado.</p>";
}
?>

    </div>

<div class="card">
    <h2>Professores</h2>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:15px;">
<style>
.prof-card{
    background:#fff;
    border-radius:16px;
    padding:15px;
    text-align:center;
    box-shadow:0 2px 8px rgba(0,0,0,0.1);
    aspect-ratio:1/1;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
}
.prof-card img{
    width:100px;
    height:100px;
    border-radius:50%;
    margin-bottom:10px;
    object-fit:cover;
}
</style>
        
        <div class="prof-card">
            <img src="https://via.placeholder.com/120" style="border-radius:50%;margin-bottom:10px;">
            <h4>Nome do Professor</h4>
        </div>

        <div class="prof-card">
            <img src="https://via.placeholder.com/120" style="border-radius:50%;margin-bottom:10px;">
            <h4>Nome do Professor</h4>
        </div>

        <div class="prof-card">
            <img src="https://via.placeholder.com/120" style="border-radius:50%;margin-bottom:10px;">
            <h4>Nome do Professor</h4>
        </div>

        <div class="prof-card">
            <img src="https://via.placeholder.com/120" style="border-radius:50%;margin-bottom:10px;">
            <h4>Nome do Professor</h4>
        </div>

    </div>
</div>

</div>

<script>
function toggleMenu(){
    document.getElementById("menu").classList.toggle("active");
}
</script>

<footer style="background:#900000;color:white;text-align:center;padding:20px;margin-top:40px;">
    <p style="margin-bottom:5px;">© 2026 ETEC Zona Leste</p>
    <small>Sistema de Gestão Escolar</small>
</footer>

</body>
</html>

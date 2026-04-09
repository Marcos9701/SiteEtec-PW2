<!-- ========================= -->
<!-- Arquivo: cursos.php -->
<!-- ========================= -->
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cursos - ETEC</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial}
body{background:#f4f4f4}

header{
background:#b20000;color:#fff;padding:15px 20px;
display:flex;justify-content:space-between;align-items:center
}

nav ul{list-style:none;display:flex}
nav ul li{margin-left:20px}
nav ul li a{color:white;text-decoration:none;font-weight:bold}

.hero{
background:url('https://images.unsplash.com/photo-1519389950473-47ba0277781c') center/cover;
height:250px;display:flex;align-items:center;justify-content:center;color:#fff
}

.hero h2{
background:rgba(0,0,0,0.6);
padding:10px 20px;border-radius:10px
}

.container{
padding:40px 20px;max-width:1100px;margin:auto
}

.cursos{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:20px
}

.curso{
background:#fff;border-radius:12px;
box-shadow:0 4px 10px rgba(0,0,0,0.1);
overflow:hidden;transition:0.3s
}

.curso:hover{
transform:translateY(-8px)
}

.curso img{
width:100%;height:160px;object-fit:cover
}

.curso-content{
padding:15px
}

.curso-content h3{margin-bottom:10px;color:#b20000}

.curso-content p{font-size:14px;margin-bottom:10px}

button{
background:#b20000;color:#fff;border:none;
padding:8px 12px;border-radius:6px;cursor:pointer
}

footer{
background:#222;color:#fff;text-align:center;padding:20px;margin-top:40px
}

.menu-toggle{display:none}

@media(max-width:768px){
nav ul{display:none;flex-direction:column;background:#b20000;position:absolute;top:60px;right:0;width:200px}
nav ul.active{display:flex}
.menu-toggle{display:block;cursor:pointer}
}
</style>

</head>
<body>

<header>
<h1>ETEC Escola Técnica</h1>
<span class="menu-toggle" onclick="toggleMenu()">☰</span>
<nav>
<ul id="menu">
<li><a href="Home.php">Home</a></li>
<li><a href="Sobre.php">Sobre</a></li>
<li><a href="Contato.php">Contato</a></li>
<li><a href="Gestão.php">Gestão</a></li>
<li><a href="Cadastro.php">Cadastro</a></li>
</ul>
</nav>
</header>

<section class="hero">
<h2>Nossos Cursos</h2>
</section>

<section class="container">
<div class="cursos">

<div class="curso">
<img src="https://images.unsplash.com/photo-1518779578993-ec3579fee39f">
<div class="curso-content">
<h3>Informática</h3>
<p>Aprenda programação, sistemas e tecnologia.</p>
<button>Saiba mais</button>
</div>
</div>

<div class="curso">
<img src="https://images.unsplash.com/photo-1551836022-d5d88e9218df">
<div class="curso-content">
<h3>Administração</h3>
<p>Gestão empresarial e empreendedorismo.</p>
<button>Saiba mais</button>
</div>
</div>

<div class="curso">
<img src="https://images.unsplash.com/photo-1588776814546-ec7e0d3f1a86">
<div class="curso-content">
<h3>Enfermagem</h3>
<p>Formação técnica na área da saúde.</p>
<button>Saiba mais</button>
</div>
</div>

<div class="curso">
<img src="https://images.unsplash.com/photo-1581091870627-3a5f8c1b9d46">
<div class="curso-content">
<h3>Logística</h3>
<p>Controle e planejamento de processos logísticos.</p>
<button>Saiba mais</button>
</div>
</div>

<div class="curso">
<img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d">
<div class="curso-content">
<h3>Desenvolvimento de Sistemas</h3>
<p>Criação de softwares e aplicações web.</p>
<button>Saiba mais</button>
</div>
</div>

<div class="curso">
<img src="https://images.unsplash.com/photo-1521791136064-7986c2920216">
<div class="curso-content">
<h3>Recursos Humanos</h3>
<p>Gestão de pessoas e ambiente organizacional.</p>
<button>Saiba mais</button>
</div>
</div>

</div>
</section>

<footer>
<p>© <?php echo date('Y'); ?> ETEC - Todos os direitos reservados</p>
</footer>

<script>
function toggleMenu(){
document.getElementById('menu').classList.toggle('active')
}
</script>

</body>
</html>

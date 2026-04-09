<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sobre - ETEC</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:Arial,sans-serif}
body{background:#f4f4f4}

header{background:#b20000;color:#fff;padding:15px 20px;display:flex;justify-content:space-between;align-items:center}
nav ul{list-style:none;display:flex}
nav ul li{margin-left:20px}
nav ul li a{color:white;text-decoration:none;font-weight:bold}

.hero{background:url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1') center/cover;height:250px;display:flex;flex-direction:column;align-items:center;justify-content:center;color:#fff;text-align:center}
.hero h2{background:rgba(0,0,0,0.6);padding:10px 20px;border-radius:10px}

.container{padding:40px 20px;max-width:1100px;margin:auto}

/* FUNDO */
body::before{
content:"";
position:fixed;
top:0;left:0;width:100%;height:100%;
background:url('https://images.unsplash.com/photo-1581093588401-22d2d7c1c74d') center/cover no-repeat;
opacity:0.08;
z-index:-1;
}

/* TIMELINE */
.timeline{position:relative;margin-top:40px}
.timeline::before{content:"";position:absolute;left:50%;width:4px;height:100%;background:#b20000;transform:translateX(-50%)}

.timeline-item{width:50%;padding:20px;position:relative}
.timeline-item:nth-child(odd){left:0}
.timeline-item:nth-child(even){left:50%}

.timeline-item::before{
content:"🎓";
position:absolute;top:20px;font-size:20px
}
.timeline-item:nth-child(odd)::before{right:-25px}
.timeline-item:nth-child(even)::before{left:-25px}

.card{
background:#fff;padding:15px;border-radius:10px;box-shadow:0 4px 10px rgba(0,0,0,0.1);
display:flex;gap:15px;align-items:center
}

.card img{
width:120px;height:90px;object-fit:cover;border-radius:8px
}

.card-content{
flex:1
}

/* ANIMAÇÃO */
.hidden{opacity:0;transform:translateY(40px);transition:all 0.6s}
.show{opacity:1;transform:translateY(0)}

footer{background:#222;color:#fff;text-align:center;padding:20px;margin-top:40px}
.menu-toggle{display:none}

@media(max-width:768px){
.timeline::before{left:20px}
.timeline-item{width:100%;left:0;padding-left:60px}
.timeline-item::before{left:15px}
.card{flex-direction:column;align-items:flex-start}
.card img{width:100%;height:150px}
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
<li><a href="Cursos.php">Cursos</a></li>
<li><a href="Contato.php">Contato</a></li>
<li><a href="Gestão.php">Gestão</a></li>
<li><a href="Cadastro.php">Cadastro</a></li>
</ul>
</nav>
</header>

<section class="hero">
<h2>Sobre a ETEC</h2>
<p>Conheça nossa evolução</p>
</section>

<section class="container">
<h2>Linha do Tempo</h2>

<div class="timeline">

<div class="timeline-item hidden">
<div class="card">
<img src="https://images.unsplash.com/photo-1581092334651-ddf26d9a09d0">
<div class="card-content">
<h3>2000</h3>
<p>Fundação da ETEC com foco em ensino técnico.</p>
</div>
</div>
</div>

<div class="timeline-item hidden">
<div class="card">
<img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c">
<div class="card-content">
<h3>2005</h3>
<p>Primeiras aulas de informática com computadores modernos.</p>
</div>
</div>
</div>

<div class="timeline-item hidden">
<div class="card">
<img src="https://images.unsplash.com/photo-1588072432836-e10032774350">
<div class="card-content">
<h3>2010</h3>
<p>Expansão das salas de aula e cursos técnicos.</p>
</div>
</div>
</div>

<div class="timeline-item hidden">
<div class="card">
<img src="https://images.unsplash.com/photo-1551836022-d5d88e9218df">
<div class="card-content">
<h3>2015</h3>
<p>Parcerias com empresas e aulas práticas.</p>
</div>
</div>
</div>

<div class="timeline-item hidden">
<div class="card">
<img src="https://images.unsplash.com/photo-1607746882042-944635dfe10e">
<div class="card-content">
<h3>2020</h3>
<p>Aulas digitais e ensino híbrido.</p>
</div>
</div>
</div>

<div class="timeline-item hidden">
<div class="card">
<img src="https://images.unsplash.com/photo-1584697964403-3e3d1e4d6c5b">
<div class="card-content">
<h3>2025</h3>
<p>Referência em ensino técnico com tecnologia avançada.</p>
</div>
</div>
</div>

</div>
</section>

<footer>
<p>© <?php echo date('Y'); ?> ETEC - Todos os direitos reservados</p>
</footer>

<script>
function toggleMenu(){document.getElementById('menu').classList.toggle('active')}

const observer=new IntersectionObserver(entries=>{
entries.forEach(entry=>{
if(entry.isIntersecting){entry.target.classList.add('show')}
})
})

document.querySelectorAll('.hidden').forEach(el=>observer.observe(el))
</script>

</body>
</html>

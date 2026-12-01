<?php
declare(strict_types=1);

session_start();

$basePath = __DIR__;
$sections = [
    'inicio' => $basePath . '/secciones/inicio.php',
    'sobre-mi' => $basePath . '/secciones/sobre-mi.php',
    'blog' => $basePath . '/secciones/blog.php',
    'contacto' => $basePath . '/secciones/contacto.php',
];

$page = isset($_GET['page']) ? (string) $_GET['page'] : 'inicio';
if (!array_key_exists($page, $sections)) {
    http_response_code(404);
    $page = '404';
    $contentFile = $basePath . '/secciones/404.php';
} else {
    $contentFile = $sections[$page];
}

$pageTitles = [
    'inicio' => 'Inicio',
    'sobre-mi' => 'Sobre mí',
    'blog' => 'Blog',
    'contacto' => 'Contacto',
    '404' => 'Página no encontrada',
];
$title = $pageTitles[$page] ?? 'Blog personal';

$posts = [
    [
        'category' => 'Desarrollo web',
        'date' => '01 de diciembre de 2026',
        'read' => '5 min de lectura',
        'title' => 'Construir proyectos para aprender de verdad',
        'excerpt' => 'La mejor forma de aprender una tecnología es convertir sus conceptos en pequeñas funcionalidades y después unirlas en un producto real.',
        'body' => 'Aprender desarrollo web no consiste únicamente en memorizar sintaxis. Consiste en resolver problemas, tomar decisiones de arquitectura y comprender cómo se conectan las distintas piezas de una aplicación. Empieza con algo pequeño, termina cada funcionalidad y documenta lo que aprendiste.',
    ],
    [
        'category' => 'Productividad',
        'date' => '25 de noviembre de 2026',
        'read' => '4 min de lectura',
        'title' => 'Mi método para estudiar programación',
        'excerpt' => 'Organizar el estudio alrededor de objetivos concretos ayuda a mantener el enfoque y medir el progreso.',
        'body' => 'Divido cada tema en objetivos pequeños. Primero estudio el concepto, luego lo practico de forma aislada y finalmente lo aplico en un proyecto. También reservo tiempo para revisar errores y escribir notas propias.',
    ],
    [
        'category' => 'Tecnología',
        'date' => '18 de noviembre de 2026',
        'read' => '6 min de lectura',
        'title' => 'De una idea a una aplicación desplegada',
        'excerpt' => 'Un proyecto personal es una oportunidad para practicar desde la interfaz hasta el despliegue en la nube.',
        'body' => 'Antes de escribir código conviene definir qué problema resuelve la aplicación y cuál es su alcance mínimo. Después se diseña una estructura clara, se implementan las funcionalidades esenciales, se prueba y finalmente se despliega.',
    ],
];

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

require $basePath . '/includes/header.php';
require $contentFile;
require $basePath . '/includes/footer.php';

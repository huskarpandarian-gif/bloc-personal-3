# Bitácora — Blog personal (PHP 8.3)

Blog personal sencillo preparado para Google App Engine Standard.

## Estructura

```text
blog-personal-php83/
├── app.yaml
├── index.php
└── api/
    ├── index.php
    ├── assets/
    │   └── css/
    │       └── styles.css
    ├── includes/
    │   ├── header.php
    │   └── footer.php
    └── secciones/
        ├── inicio.php
        ├── sobre-mi.php
        ├── blog.php
        ├── contacto.php
        └── 404.php
```

## Ejecutar localmente

Desde la raíz del proyecto:

```bash
php -S localhost:8000
```

Abre http://localhost:8000

## Desplegar en Google App Engine

1. Instala y configura Google Cloud CLI.
2. Selecciona tu proyecto:

```bash
gcloud init
gcloud config set project ID_DE_TU_PROYECTO
```

3. Si aún no creaste la aplicación de App Engine, inicialízala:

```bash
gcloud app create --region=REGION
```

4. Despliega desde la carpeta raíz (donde está `app.yaml`):

```bash
gcloud app deploy
```

5. Abre la aplicación:

```bash
gcloud app browse
```

## Personalización

- Cambia el nombre y el contenido en `api/secciones/`.
- Los artículos de ejemplo están definidos en `api/index.php`, dentro del arreglo `$posts`.
- Cambia `hola@tublog.com` en `api/secciones/contacto.php` por tu correo.
- Los estilos están en `api/assets/css/styles.css`.

## Nota sobre el formulario

El formulario de contacto usa `mailto:` y abre el cliente de correo del visitante. No guarda mensajes en el servidor. Para recibir mensajes directamente desde la web, conecta más adelante un servicio de correo o crea un endpoint backend.

## Nota de seguridad y arquitectura

`index.php` en la raíz es un front controller mínimo para que App Engine encuentre el punto de entrada predeterminado. El enrutamiento, las secciones, las vistas compartidas y los estilos permanecen dentro de `api/`, tal como se solicitó.

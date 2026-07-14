# EasyFund

Sitio PHP inicial para EasyFund inspirado en la estructura comercial de una fintech de creditos digitales.

## Estructura

La raiz del proyecto conserva solo `index.php` y la carpeta `landing-page`. Todo el contenido interno queda organizado por tipo:

- `landing-page/app`: enrutador principal.
- `landing-page/assets`: estilos, scripts e imagenes.
- `landing-page/config`: configuracion y helpers de rutas.
- `landing-page/data`: textos reutilizables.
- `landing-page/pages`: paginas visibles del sitio.
- `landing-page/partials`: encabezado y pie de pagina.
- `landing-page/database`: scripts de base de datos.
- `landing-page/docs`: archivos de soporte como Docker y esta guia.

## Probar en XAMPP

1. Copiar la carpeta `easyfund` a `C:\xampp\htdocs\easyfund`.
2. Iniciar Apache desde XAMPP.
3. Abrir `http://localhost/easyfund/`.

## Base de datos

El archivo `landing-page/database/database.sql` crea la base `easyfund` y una tabla `leads` para la siguiente etapa.

La conexion se configura desde `landing-page/config/.env`. Para otros ambientes, copiar `landing-page/config/.env.example`, ajustar los valores y evitar publicar credenciales reales.

## Probar con Docker

```bash
docker build -f landing-page/docs/Dockerfile -t easyfund .
docker run --rm -p 3020:80 easyfund
```

Abrir `http://localhost:3020/`.

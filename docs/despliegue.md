# Despliegue de Náutica Bahía



## 1. Descripción del proyecto



Náutica Bahía es una aplicación web desarrollada en PHP que permite mostrar un catálogo de productos de alquiler y sus precios por día.



La aplicación utiliza una arquitectura MVC, separando la configuración, el acceso a los datos y la presentación de la información.



El objetivo de esta práctica es conseguir que la misma aplicación funcione tanto en un entorno local con Docker como en producción utilizando Render.



## 2. Arquitectura de la aplicación



### Entorno local



En local se utiliza Docker Compose para ejecutar dos servicios:



\- **app:** contenedor con PHP y Apache que ejecuta la aplicación.

\- **db:** contenedor MySQL que almacena los productos.



La aplicación se conecta al servicio de base de datos utilizando el nombre `db` como servidor.



### Entorno de producción



En producción se utiliza Render:



\- **Web Service:** ejecuta la aplicación PHP mediante Docker y Apache.

\- **PostgreSQL:** almacena los productos en una base de datos independiente.



En producción, la conexión se configura mediante variables de entorno.



## 3. Variables de entorno



La aplicación utiliza las siguientes variables para conectarse a la base de datos:



| Variable | Función |

|---|---|

| `DB_HOST` | Dirección del servidor de base de datos. |

| `DB_PORT` | Puerto de conexión. |

| `DB_NAME` | Nombre de la base de datos. |

| `DB_USER` | Usuario de la base de datos. |

| `DB_PASSWORD` | Contraseña de acceso. |

| `DB_DRIVER` | Motor de base de datos utilizado. |

| `BASE_URL` | Dirección base de la aplicación. |



No se incluyen contraseñas ni credenciales reales en este documento.



En local, la aplicación utiliza el archivo `config/config.ini` cuando no encuentra las variables de entorno.



En Render, utiliza las variables configuradas en el apartado Environment del servicio.



## 4. Proceso de despliegue en Render



Los pasos realizados para desplegar la aplicación fueron:



1\. Preparar la aplicación PHP para funcionar con Docker.

2\. Configurar el Dockerfile para instalar las extensiones necesarias de PHP.

3\. Crear el repositorio en GitHub.

4\. Subir el proyecto a la rama `deploy_render`.

5\. Crear una base de datos PostgreSQL en Render.

6\. Crear un Web Service en Render conectado al repositorio de GitHub.

7\. Configurar las variables de entorno necesarias para la conexión.

8\. Configurar el servicio para utilizar PostgreSQL.

9\. Esperar a que Render construya y despliegue la aplicación.

10\. Comprobar que la página pública muestra correctamente los productos.



URL de producción:



https://nautica-php-render.onrender.com



## 5. Comprobaciones realizadas



Se realizaron las siguientes comprobaciones:



\- Funcionamiento local utilizando `config.ini`.

\- Funcionamiento local simulando la configuración mediante variables de entorno.

\- Conexión correcta con MySQL en Docker.

\- Conexión correcta con PostgreSQL en Render.

\- Visualización de los cinco productos del catálogo en producción.

\- Comprobación de que la configuración de producción se lee desde variables de entorno.



## 6. Errores encontrados y soluciones



### Error 1: Credenciales incorrectas en MySQL



Se produjo un error de acceso a la base de datos con el código 1045.



**Causa:** el usuario o la contraseña configurados eran incorrectos.



**Solución:** comprobar las credenciales de conexión y corregirlas.



### Error 2: Servidor de base de datos incorrecto



Se produjo un error con el código 2002.



**Causa:** se utilizó `localhost` como servidor de base de datos desde el contenedor de la aplicación.



**Solución:** utilizar `db`, que es el nombre del servicio MySQL definido en Docker Compose.



### Error 3: Base de datos incorrecta



Se produjo un error con el código 1044.



**Causa:** se indicó un nombre de base de datos que no existía o para el que el usuario no tenía permisos.



**Solución:** comprobar el nombre de la base de datos y los permisos del usuario.



### Error 4: Contraseña incorrecta en PostgreSQL de Render



En producción apareció el error:



`SQLSTATE\[08006] \[7] FATAL: password authentication failed`



**Causa:** la contraseña configurada en la variable `DB_PASSWORD` era incorrecta.



**Solución:** restaurar la contraseña correcta en las variables de entorno de Render y esperar a que finalizara el nuevo despliegue.



Después de corregirla, la aplicación volvió a conectarse correctamente con PostgreSQL y mostró los cinco productos.



## 7. Medidas de seguridad



Para proteger la aplicación se deben tener en cuenta las siguientes medidas:



1\. No subir contraseñas ni credenciales reales a GitHub.

2\. Guardar las credenciales de producción en las variables de entorno de Render.

3\. Utilizar contraseñas seguras para las bases de datos.

4\. No mostrar mensajes técnicos ni credenciales al público en producción.

5\. Limitar los permisos de los usuarios de la base de datos a los necesarios.



## 8. Resultado final



La aplicación Náutica Bahía se encuentra desplegada correctamente en Render.



Se ha comprobado que funciona utilizando variables de entorno y que puede conectarse a PostgreSQL 18.7.



El catálogo muestra los cinco productos con sus respectivos precios y la aplicación funciona en el entorno de producción.



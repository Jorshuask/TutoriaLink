# TutoríaLink

Plataforma web para pedir y organizar tutorías entre estudiantes de la UTP. El estudiante busca un tutor por materia y día, le pide una tutoría, y el tutor la acepta o la rechaza. Después de darla, el tutor escribe un resumen. El administrador maneja los usuarios y las materias.

Proyecto semestral de Ingeniería Web · UTP · Grupo 8 · 1SF-133 · II semestre de 2026.

## Fases

| Carpeta | Fase | Qué tiene |
|---|---|---|
| [`fase-4/`](fase-4/) | Fase 4: backend | La web completa con **PHP y MySQL**: inicio de sesión real, roles, solicitudes guardadas en la base de datos, seguimiento y administración. |
| [`fase-3/`](fase-3/) | Fase 3: frontend | Las pantallas en HTML, CSS y JavaScript. Los datos se guardan solo en el navegador. |

## Probar la Fase 4

Se necesita XAMPP con Apache y MySQL encendidos.

1. Copiar la carpeta `fase-4/tutorialink` dentro de `C:\xampp\htdocs\`.
2. Abrir http://localhost/phpmyadmin, ir a **Importar** y elegir `fase-4/base_de_datos/tutorialink.sql`.
3. Abrir http://localhost/tutorialink

Cuentas de prueba, todas con la clave `1234`:

- `laura@utp.ac.pa`: estudiante
- `ana@utp.ac.pa`: tutora
- `admin@utp.ac.pa`: administrador

Los pasos completos están en [`fase-4/COMO_PROBAR.txt`](fase-4/COMO_PROBAR.txt).

## Documentación de la Fase 4

- [`Documentacion_Fase4_Grupo8_TutoriaLink.pdf`](fase-4/docs/Documentacion_Fase4_Grupo8_TutoriaLink.pdf): arquitectura, diagrama entidad-relación, diccionario de datos, diagrama de componentes, diagrama de clases, capturas e instalación.
- [`Casos_de_prueba_TutoriaLink_Fase4.pdf`](fase-4/docs/Casos_de_prueba_TutoriaLink_Fase4.pdf): 47 casos de prueba con resultado esperado y obtenido.

## Versión en línea de la Fase 3

https://jorshuask.github.io/TutoriaLink/ abre la Fase 3. La Fase 4 no se puede publicar en GitHub Pages porque Pages no ejecuta PHP ni MySQL; se prueba en XAMPP.

## Equipo

Whorlyn Bustos, Emmanuel Hernández, Jeremy Martínez y Jorshua Jiménez.
Profesora: Dra. Elba Valderrama Bahamóndez.

# Calculadora de Mezcla de Materiales - Matera o Macetas

Aplicación web en PHP que permite calcular la cantidad y el costo total de los materiales para una mezcla según porcentajes predefinidos.  
Además, ofrece la opción de exportar los resultados en formato  **Bloc de Notas (.txt)**.

---

## 📌 Características
- Cálculo automático de cantidades de materiales según un volumen total ingresado.
- Tabla detallada con:
  - Material
  - Porcentaje
  - Cantidad (g/lt)
  - Costo
- Suma automática del total de costos.
- Exportación de resultados a:
  - Bloc de notas (.txt)
- Interfaz simple y adaptable.
- Fondo personalizable con opacidad.

---

## 📂 Estructura del Proyecto
```
/includes
  header.php        -> Encabezado y navegación
  footer.php        -> Pie de página

/js
  scripts.js        -> Funciones JS (si son necesarias)

/public
  /image
    background.jpg  -> Imagen de fondo


style.css           -> Estilos de la aplicación

export_txt.php      -> Exportación texto plano txt
procesar.php        -> Procesa los datos y muestra resultados
index.php           -> Página principal con formulario
```

---

## ⚙️ Requisitos
- Servidor web (Apache, Nginx, etc.)
- PHP 7.4 o superior
- Extensiones PHP:
  - php-mbstring
  - php-xml
  - php-zip (para exportar Excel)
- Navegador moderno

---

## 🚀 Uso
1. Colocar el proyecto en tu servidor local o hosting.
2. Abrir en el navegador: `http://localhost/tu_proyecto`
3. Ingresar la cantidad total de mezcla y los valores unitarios de cada material.
4. Presionar **Calcular**.
5. Visualizar los resultados en tabla.
6. Descargar en **Excel** o **TXT** con los botones.

---

## 🎨 Personalización del Fondo
La imagen de fondo se encuentra en:  
`/public/image/background.jpg`  

Puedes cambiarla reemplazando el archivo con otro del mismo nombre o actualizando el `background-image` en `style.css`.

---

## 📜 Licencia
Proyecto bajo licencia **MIT**.  
Puedes usarlo y modificarlo libremente.

# App Gestión de Servicios Sociales - Planos Arquitectónicos

## 📐 Proyecto Arquitectónico

Este directorio contiene los planos arquitectónicos profesionales para la casa de gestión de servicios sociales.

### 📄 Especificación de Diseño

Documento de especificación completo: [DESIGN_SPEC.md](DESIGN_SPEC.md)

Contiene:
- Contexto y terreno (15m × 45m)
- Programa arquitectónico detallado
- Estrategia de luz natural
- Especificaciones técnicas constructivas
- Cronograma y presupuesto estimado

### 📋 Planos Generados

**Archivo Principal:** `planos/output/Casa_Gestión_Servicios_Sociales_Planos.pdf`

El PDF contiene 4 páginas:

1. **Página 1: Plano de Planta Baja**
   - Distribución completa con todas las zonas
   - Garaje doble frontal
   - Zona social (cocina con isla, comedor, living)
   - Zona privada (dormitorios y baños)
   - Cotas y dimensiones

2. **Página 2: Elevaciones**
   - Elevación frontal (vista oeste hacia calle)
   - Elevación lateral (vista longitudinal)
   - Proyección de expansión futura (2do piso + terraza)

3. **Página 3: Plano de Servicios**
   - Instalación eléctrica (circuitos, puntos de luz)
   - Instalación sanitaria (agua fría, desagüe)
   - Leyenda de servicios

4. **Página 4: Portada y Resumen**
   - Especificaciones generales del proyecto
   - Programa arquitectónico resumido
   - Orientación y estrategia de diseño

### 🛠️ Generar Planos

Para regenerar o modificar los planos:

```bash
cd planos
python main.py
```

**Requisitos:**
- Python 3.8+
- reportlab (`pip install reportlab`)

### 📁 Estructura del Proyecto

```
_cavenaghi/
├── README.md                           # Este archivo
├── DESIGN_SPEC.md                      # Especificación de diseño
├── QUICKSTART.md                       # Guía inicio rápido (si aplica)
├── planos/                             # Generador de planos
│   ├── utils.py                        # Utilidades y constantes
│   ├── architectural_elements.py       # Elementos arquitectónicos
│   ├── floor_plan.py                   # Generador planta baja
│   ├── elevations.py                   # Generador elevaciones
│   ├── services_plan.py                # Generador servicios
│   ├── generate_plans.py               # Script principal
│   ├── main.py                         # Punto de entrada
│   ├── .gitignore                      # Ignorar PDFs y caché
│   └── output/                         # Salida de PDFs
│       └── Casa_Gestión_Servicios_Sociales_Planos.pdf
├── docs/                               # Documentación técnica
│   └── superpowers/
│       ├── specs/                      # Especificaciones
│       │   └── 2026-05-13-planos-arquitectonicos-design.md
│       └── plans/                      # Planes de implementación
│           └── 2026-05-13-planos-arquitectonicos.md
└── .git/                               # Repositorio local
```

### 🎯 Características del Diseño

- **Terreno:** 15m (frente) × 45m (profundidad)
- **Área Construida:** ~160 m² (planta baja)
- **Estilo:** Líneas modernas, máxima luz natural

**Zonificación:**
- Garaje doble frontal (2 autos)
- Cocina con isla semi-abierta (centro social)
- Comedor y living fusionables
- Dormitorio principal + baño en suite + vestidor
- Dormitorio niño/adolescente + oficina
- 2.5 baños distribuidos

**Orientación:**
- Frente: Oeste (hacia calle abierta)
- Laterales: Este (construcciones existentes)
- Estrategia: Máxima luz natural mediante orientación inteligente

### 🚀 Tecnologías Utilizadas

- **Python 3.8+** - Lenguaje de programación
- **ReportLab** - Generación de PDF vectorial
- **Git** - Control de versiones

### 📞 Notas

- Los PDFs se generan automáticamente desde el código
- La escala es 1:100 (1cm = 1m)
- El proyecto está preparado para expandir un segundo piso

---

**Generado:** 14 de mayo de 2026  
**Versión:** 1.0.0

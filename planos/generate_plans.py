"""Script principal para generar PDF con todos los planos."""

import os
from reportlab.pdfgen import canvas
from reportlab.lib.pagesizes import A3
from reportlab.lib import colors
from datetime import datetime

from floor_plan import FloorPlan
from elevations import Elevations
from services_plan import ServicesPlan

def generate_architectural_plans(output_path=None):
    """
    Genera PDF con todos los planos arquitectónicos.

    Args:
        output_path (str): Ruta de salida del PDF. Default: planos/output/

    Returns:
        str: Ruta completa del PDF generado
    """

    if output_path is None:
        base_dir = os.path.dirname(__file__)
        output_dir = os.path.join(base_dir, "output")
        os.makedirs(output_dir, exist_ok=True)
        output_path = os.path.join(
            output_dir,
            "Casa_Gestión_Servicios_Sociales_Planos.pdf"
        )

    print(f"Generando planos arquitectónicos...")
    print(f"Salida: {output_path}")

    # Crear canvas PDF (tamaño A3)
    c = canvas.Canvas(output_path, pagesize=A3)

    # Página 1: Plano de planta baja
    print("Generando página 1: Plano de planta baja...")
    floor_plan = FloorPlan(c)
    floor_plan.generate()
    c.showPage()

    # Página 2: Elevaciones
    print("Generando página 2: Elevaciones...")
    elevations = Elevations(c)
    elevations.generate()
    c.showPage()

    # Página 3: Plano de servicios
    print("Generando página 3: Plano de servicios...")
    services = ServicesPlan(c)
    services.generate()
    c.showPage()

    # Página 4: Portada/Resumen
    print("Generando página 4: Portada...")
    _draw_cover_page(c)
    c.showPage()

    # Guardar PDF
    c.save()
    print(f"\n[SUCCESS] PDF generado exitosamente: {output_path}")

    return output_path

def _draw_cover_page(c):
    """Dibuja la portada del proyecto."""
    from reportlab.lib.pagesizes import A3

    width, height = A3

    # Título principal
    c.setFont("Helvetica-Bold", 28)
    c.drawCentredString(width/2, height - 100, "PROYECTO ARQUITECTÓNICO")

    # Subtítulo
    c.setFont("Helvetica-Bold", 20)
    c.drawCentredString(width/2, height - 150, "Casa Gestión de Servicios Sociales")

    # Especificaciones generales
    c.setFont("Helvetica", 11)
    spec_y = height - 220
    specs = [
        f"Fecha de Proyecto: {datetime.now().strftime('%d de %B de %Y')}",
        "Terreno: 15m (frente) × 45m (profundidad)",
        "Área Construida: ~160 m² (Planta Baja)",
        "Estructura: Preparada para expansión futura (2do piso + terraza)",
        "Estilos: Líneas modernas, máxima luz natural",
        "",
        "PROGRAMA ARQUITECTÓNICO:",
        "• Garaje doble frontal (2 autos)",
        "• Cocina con isla semi-abierta (centro social)",
        "• Comedor y Living fusionables",
        "• Dormitorio principal con baño en suite y vestidor",
        "• Dormitorio niño/adolescente + oficina temporal",
        "• 2.5 baños distribuidos",
        "",
        "ORIENTACIÓN:",
        "• Frente: Oeste (hacia calle abierta, sin construcciones)",
        "• Laterales: Este (construcciones existentes)",
        "• Estrategia: Máxima luz natural mediante orientación inteligente",
    ]

    for spec in specs:
        c.drawString(60, spec_y, spec)
        spec_y -= 20

    # Pie de página
    c.setFont("Helvetica", 9)
    c.drawString(60, 40, "Diseñado por: Arquitecto (Usuario) | Escala: 1:100 | PDF Generado automáticamente")

if __name__ == "__main__":
    generate_architectural_plans()

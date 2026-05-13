"""Genera elevaciones (vistas frontales, laterales) del proyecto."""

from reportlab.lib import colors
from reportlab.lib.units import cm
from .utils import PAGE_WIDTH, PAGE_HEIGHT

class Elevations:
    """Genera elevaciones del proyecto."""

    def __init__(self, canvas_obj):
        self.canvas = canvas_obj
        self.start_x = 50
        self.start_y = 50
        self.scale = cm / 1  # 1 cm = 1 metro

    def draw_title(self):
        """Dibuja título de la página de elevaciones."""
        self.canvas.setFont("Helvetica-Bold", 16)
        self.canvas.drawString(self.start_x, PAGE_HEIGHT - 30, "ELEVACIONES")

        self.canvas.setFont("Helvetica", 10)
        self.canvas.drawString(self.start_x, PAGE_HEIGHT - 50, "Vista Frontal (Oeste) | Vista Lateral | Vista Posterior")

    def draw_elevation_west(self):
        """Dibuja elevación frontal (oeste)."""
        elev_x = self.start_x
        elev_y = PAGE_HEIGHT - 150

        self.canvas.setFont("Helvetica-Bold", 11)
        self.canvas.drawString(elev_x, elev_y + 10, "ELEVACIÓN FRONTAL (OESTE - hacia calle)")

        suelo_y = elev_y - 80
        self.canvas.setStrokeColor(colors.black)
        self.canvas.setLineWidth(2)
        self.canvas.line(elev_x, suelo_y, elev_x + 15*self.scale, suelo_y)

        muro_h = 3 * self.scale
        self.canvas.setFillColor(colors.HexColor("#CCCCCC"))
        self.canvas.rect(elev_x, suelo_y, 15*self.scale, muro_h, fill=1)

        puerta_w = 3.5 * self.scale
        puerta_h = 2.5 * self.scale

        self.canvas.setStrokeColor(colors.HexColor("#8B6F47"))
        self.canvas.setLineWidth(1)
        self.canvas.rect(elev_x + 1*self.scale, suelo_y + 0.3*self.scale, puerta_w, puerta_h, fill=0)
        self.canvas.rect(elev_x + 5.5*self.scale, suelo_y + 0.3*self.scale, puerta_w, puerta_h, fill=0)

        ventana_w = 2 * self.scale
        ventana_h = 1.5 * self.scale
        self.canvas.setFillColor(colors.HexColor("#B3D9FF"))
        self.canvas.rect(elev_x + 2*self.scale, suelo_y + 3.2*self.scale, ventana_w, ventana_h, fill=1)
        self.canvas.rect(elev_x + 5*self.scale, suelo_y + 3.2*self.scale, ventana_w, ventana_h, fill=1)
        self.canvas.rect(elev_x + 8*self.scale, suelo_y + 3.2*self.scale, ventana_w, ventana_h, fill=1)

        self.canvas.setFont("Helvetica", 8)
        self.canvas.drawString(elev_x - 20, suelo_y + 1.5*self.scale, "3.0m")
        self.canvas.drawString(elev_x + 7*self.scale - 10, suelo_y - 15, "15.0m")

    def draw_elevation_side(self):
        """Dibuja elevación lateral."""
        elev_x = self.start_x + 200
        elev_y = PAGE_HEIGHT - 150

        self.canvas.setFont("Helvetica-Bold", 11)
        self.canvas.drawString(elev_x, elev_y + 10, "ELEVACIÓN LATERAL (profundidad)")

        suelo_y = elev_y - 80
        self.canvas.setStrokeColor(colors.black)
        self.canvas.setLineWidth(2)
        self.canvas.line(elev_x, suelo_y, elev_x + 45*self.scale, suelo_y)

        muro_h = 3 * self.scale
        self.canvas.setFillColor(colors.HexColor("#CCCCCC"))
        self.canvas.rect(elev_x, suelo_y, 45*self.scale, muro_h, fill=1)

        ventana_w = 1.5 * self.scale
        ventana_h = 1.5 * self.scale
        self.canvas.setFillColor(colors.HexColor("#B3D9FF"))
        for i in range(0, 4):
            x = elev_x + i * 10 * self.scale
            self.canvas.rect(x, suelo_y + 3.2*self.scale, ventana_w, ventana_h, fill=1)

        self.canvas.setFont("Helvetica", 8)
        self.canvas.drawString(elev_x + 22*self.scale - 10, suelo_y - 15, "45.0m")

    def draw_future_expansion(self):
        """Dibuja la opción de expansión futura (2do piso)."""
        elev_x = self.start_x + 50
        elev_y = PAGE_HEIGHT - 350

        self.canvas.setFont("Helvetica-Bold", 11)
        self.canvas.drawString(elev_x, elev_y, "EXPANSIÓN FUTURA (Opcional - 2do Piso)")

        suelo_y = elev_y - 80

        self.canvas.setFillColor(colors.HexColor("#CCCCCC"))
        self.canvas.rect(elev_x, suelo_y, 15*self.scale, 3*self.scale, fill=1)

        self.canvas.setFillColor(colors.HexColor("#E6E6FA"))
        self.canvas.rect(elev_x + 1*self.scale, suelo_y + 3*self.scale, 13*self.scale, 3*self.scale, fill=1)

        self.canvas.setFillColor(colors.HexColor("#F0F0F0"))
        self.canvas.rect(elev_x + 2*self.scale, suelo_y + 6*self.scale, 11*self.scale, 1*self.scale, fill=1)

        self.canvas.setFont("Helvetica", 8)
        self.canvas.drawString(elev_x + 3*self.scale, suelo_y + 1.5*self.scale, "Planta Baja")
        self.canvas.drawString(elev_x + 3*self.scale, suelo_y + 4.5*self.scale, "2do Piso (futuro)")
        self.canvas.drawString(elev_x + 3*self.scale, suelo_y + 6.5*self.scale, "Terraza")

    def generate(self):
        """Genera todas las elevaciones."""
        self.draw_title()
        self.draw_elevation_west()
        self.draw_elevation_side()
        self.draw_future_expansion()

        print("✓ Elevaciones generadas")

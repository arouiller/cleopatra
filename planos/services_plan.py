"""Genera plano de servicios (instalaciones eléctrica, sanitaria, etc)."""

from reportlab.lib import colors
from reportlab.lib.units import cm
from .utils import PAGE_WIDTH, PAGE_HEIGHT

class ServicesPlan:
    """Genera plano de servicios e instalaciones."""

    def __init__(self, canvas_obj):
        self.canvas = canvas_obj
        self.start_x = 50
        self.start_y = 50
        self.scale = cm / 1

    def draw_title_and_legend(self):
        """Dibuja título y leyenda de servicios."""
        self.canvas.setFont("Helvetica-Bold", 16)
        self.canvas.drawString(self.start_x, PAGE_HEIGHT - 30, "PLANO DE SERVICIOS")

        legend_y = PAGE_HEIGHT - 70
        self.canvas.setFont("Helvetica-Bold", 10)
        self.canvas.drawString(self.start_x, legend_y, "LEYENDA:")

        legend_items = [
            ("Electricidad", colors.yellow, legend_y - 20),
            ("Agua Fría", colors.blue, legend_y - 35),
            ("Desagüe", colors.grey, legend_y - 50),
            ("Gas", colors.orange, legend_y - 65),
            ("Puntos de luz", colors.HexColor("#FFD700"), legend_y - 80),
        ]

        for label, color, y in legend_items:
            self.canvas.setFillColor(color)
            self.canvas.circle(self.start_x + 10, y, 3, fill=1)

            self.canvas.setFont("Helvetica", 8)
            self.canvas.setFillColor(colors.black)
            self.canvas.drawString(self.start_x + 25, y - 2, label)

    def draw_electrical_plan(self):
        """Dibuja red eléctrica."""
        plan_y = PAGE_HEIGHT - 150

        self.canvas.setFont("Helvetica-Bold", 11)
        self.canvas.drawString(self.start_x, plan_y, "INSTALACIÓN ELÉCTRICA")

        tablero_x = self.start_x + 2*self.scale
        tablero_y = plan_y - 50
        self.canvas.setFillColor(colors.HexColor("#FFD700"))
        self.canvas.circle(tablero_x, tablero_y, 5, fill=1)
        self.canvas.setFont("Helvetica", 7)
        self.canvas.drawString(tablero_x - 10, tablero_y - 15, "Tablero")

        self.canvas.setStrokeColor(colors.HexColor("#FFD700"))
        self.canvas.setLineWidth(0.5)

        self.canvas.line(tablero_x, tablero_y, tablero_x + 3*self.scale, tablero_y - 2*self.scale)

        for i in range(5):
            x = tablero_x + 2*self.scale + i*3*self.scale
            y = tablero_y - 3*self.scale
            self.canvas.setFillColor(colors.HexColor("#FFFF99"))
            self.canvas.circle(x, y, 2, fill=1)

        self.canvas.setFont("Helvetica", 7)
        self.canvas.setFillColor(colors.black)
        self.canvas.drawString(self.start_x, plan_y - 120, "• Punto de luz cada zona")
        self.canvas.drawString(self.start_x, plan_y - 130, "• Circuitos separados por área")
        self.canvas.drawString(self.start_x, plan_y - 140, "• Diferenciales en baños")

    def draw_water_plan(self):
        """Dibuja red de agua fría y desagüe."""
        plan_y = PAGE_HEIGHT - 280

        self.canvas.setFont("Helvetica-Bold", 11)
        self.canvas.drawString(self.start_x + 200, plan_y, "INSTALACIÓN SANITARIA")

        medidor_x = self.start_x + 200 + 2*self.scale
        medidor_y = plan_y - 50
        self.canvas.setFillColor(colors.blue)
        self.canvas.circle(medidor_x, medidor_y, 4, fill=1)
        self.canvas.setFont("Helvetica", 7)
        self.canvas.drawString(medidor_x - 15, medidor_y - 15, "Medidor")

        self.canvas.setStrokeColor(colors.blue)
        self.canvas.setLineWidth(1)

        self.canvas.line(medidor_x, medidor_y, medidor_x + 3*self.scale, medidor_y - 2*self.scale)

        for i in range(3):
            x = medidor_x + 2*self.scale + i*4*self.scale
            y = medidor_y - 3*self.scale
            self.canvas.circle(x, y, 2, fill=0)

        self.canvas.setStrokeColor(colors.grey)
        self.canvas.setLineWidth(1)
        self.canvas.line(medidor_x, medidor_y - 5*self.scale, medidor_x + 12*self.scale, medidor_y - 5*self.scale)

        self.canvas.setFont("Helvetica", 7)
        self.canvas.setFillColor(colors.black)
        self.canvas.drawString(self.start_x + 200, plan_y - 120, "• Agua fría desde entrada única")
        self.canvas.drawString(self.start_x + 200, plan_y - 130, "• Desagüe centralizado")
        self.canvas.drawString(self.start_x + 200, plan_y - 140, "• Trampas en cocina y baños")

    def generate(self):
        """Genera plano de servicios completo."""
        self.draw_title_and_legend()
        self.draw_electrical_plan()
        self.draw_water_plan()

        print("✓ Plano de servicios generado")

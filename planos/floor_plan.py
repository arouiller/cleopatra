"""Genera el plano de planta baja con todas las zonas y servicios."""

from reportlab.lib import colors
from reportlab.lib.units import cm
from .architectural_elements import Wall, Door, Window, Space, Dimension
from .utils import PAGE_WIDTH, PAGE_HEIGHT

class FloorPlan:
    """Genera el plano de planta baja."""

    def __init__(self, canvas_obj):
        self.canvas = canvas_obj
        self.start_x = 50
        self.start_y = 50
        self.scale = cm / 1  # 1 cm = 1 metro

    def draw_title_and_legend(self):
        """Dibuja títulos y leyenda del plano."""
        self.canvas.setFont("Helvetica-Bold", 16)
        self.canvas.drawString(self.start_x, PAGE_HEIGHT - 30, "PLANO DE PLANTA BAJA")

        self.canvas.setFont("Helvetica", 10)
        self.canvas.drawString(self.start_x, PAGE_HEIGHT - 50, "Casa Gestión de Servicios Sociales | Terreno 15m x 45m")

        self.canvas.setFont("Helvetica", 8)
        self.canvas.drawString(self.start_x, PAGE_HEIGHT - 65, "Escala: 1:100 (1cm = 1m)")

    def draw_terreno_boundary(self):
        """Dibuja el contorno del terreno (15m x 45m)."""
        terreno_w = 15 * self.scale
        terreno_h = 45 * self.scale

        self.canvas.setStrokeColor(colors.red)
        self.canvas.setLineWidth(2)
        self.canvas.rect(self.start_x, self.start_y, terreno_w, terreno_h, fill=0)

        self.canvas.setFont("Helvetica-Bold", 10)
        self.canvas.setFillColor(colors.red)
        self.canvas.drawString(self.start_x + terreno_w/2 - 30, self.start_y + terreno_h + 10, "OESTE (calle)")
        self.canvas.drawString(self.start_x + terreno_w/2 - 30, self.start_y - 20, "ESTE")

    def draw_garaje(self):
        """Dibuja el garaje doble frontal."""
        garage_w = 15 * self.scale
        garage_h = 3 * self.scale

        space = Space(
            self.start_x,
            self.start_y + 45 * self.scale - garage_h,
            garage_w,
            garage_h,
            "GARAJE (2 autos)",
            space_type="social",
            area_m2=45
        )
        space.draw(self.canvas)

        mid_x = self.start_x + garage_w / 2
        self.canvas.setStrokeColor(colors.grey)
        self.canvas.setLineWidth(1)
        self.canvas.line(mid_x, self.start_y + 45*self.scale - garage_h, mid_x, self.start_y + 45*self.scale)

        self.canvas.setFont("Helvetica", 8)
        self.canvas.drawString(self.start_x + 2, self.start_y + 45*self.scale - garage_h/2 + 3, "Auto 1")
        self.canvas.drawString(mid_x + 2, self.start_y + 45*self.scale - garage_h/2 + 3, "Auto 2")

    def draw_zona_social(self):
        """Dibuja la zona social (cocina, comedor, living)."""
        zona_y_start = self.start_y + 30 * self.scale
        zona_h = 12 * self.scale
        zona_w = 15 * self.scale

        cocina = Space(
            self.start_x,
            zona_y_start,
            5 * self.scale,
            4 * self.scale,
            "COCINA\n(isla)",
            space_type="social",
            area_m2=20
        )
        cocina.draw(self.canvas)

        comedor = Space(
            self.start_x + 5 * self.scale,
            zona_y_start + 4 * self.scale,
            5 * self.scale,
            3 * self.scale,
            "COMEDOR",
            space_type="social",
            area_m2=15
        )
        comedor.draw(self.canvas)

        living = Space(
            self.start_x,
            zona_y_start - 5 * self.scale,
            15 * self.scale,
            5 * self.scale,
            "LIVING",
            space_type="social",
            area_m2=75
        )
        living.draw(self.canvas)

    def draw_zona_privada(self):
        """Dibuja la zona privada (dormitorios)."""
        zona_y_start = self.start_y
        zona_h = 12 * self.scale

        dorm_principal = Space(
            self.start_x,
            zona_y_start + 3 * self.scale,
            7 * self.scale,
            5 * self.scale,
            "DORM. PRINCIPAL\n+ baño + vestidor",
            space_type="private",
            area_m2=25
        )
        dorm_principal.draw(self.canvas)

        dorm_nino = Space(
            self.start_x + 8 * self.scale,
            zona_y_start + 3 * self.scale,
            3.5 * self.scale,
            3 * self.scale,
            "DORM. NIÑO",
            space_type="private",
            area_m2=12
        )
        dorm_nino.draw(self.canvas)

        oficina = Space(
            self.start_x + 8 * self.scale,
            zona_y_start,
            3.5 * self.scale,
            3 * self.scale,
            "OFICINA",
            space_type="private",
            area_m2=10
        )
        oficina.draw(self.canvas)

    def draw_windows_and_doors(self):
        """Dibuja ventanas y puertas en el plano."""
        window1 = Window(self.start_x + 2*self.scale, self.start_y + 30*self.scale, 3*self.scale, 10)
        window1.draw(self.canvas)

        door1 = Door(self.start_x + 12*self.scale, self.start_y + 30*self.scale, 3*self.scale, 10, door_type="sliding")
        door1.draw(self.canvas)

    def draw_dimensions(self):
        """Dibuja cotas dimensionales."""
        dim_width = Dimension(
            self.start_x,
            self.start_y - 15,
            self.start_x + 15*self.scale,
            self.start_y - 15,
            "15.00 m"
        )
        dim_width.draw(self.canvas)

        dim_height = Dimension(
            self.start_x - 15,
            self.start_y,
            self.start_x - 15,
            self.start_y + 45*self.scale,
            "45.00 m"
        )
        dim_height.draw(self.canvas)

    def generate(self):
        """Genera el plano completo."""
        self.draw_title_and_legend()
        self.draw_terreno_boundary()
        self.draw_garaje()
        self.draw_zona_social()
        self.draw_zona_privada()
        self.draw_windows_and_doors()
        self.draw_dimensions()

        print("✓ Plano de planta baja generado")

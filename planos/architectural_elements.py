"""Elementos arquitectónicos reutilizables para dibujos."""

from reportlab.pdfgen import canvas
from reportlab.lib import colors
import math

class Wall:
    """Representa un muro."""

    def __init__(self, x1, y1, x2, y2, thickness=10, label=""):
        self.x1, self.y1 = x1, y1
        self.x2, self.y2 = x2, y2
        self.thickness = thickness
        self.label = label

    def draw(self, c):
        """Dibuja un muro como línea gruesa."""
        c.setStrokeColor(colors.black)
        c.setLineWidth(self.thickness)
        c.line(self.x1, self.y1, self.x2, self.y2)

        if self.label:
            c.setFont("Helvetica", 8)
            c.drawString(self.x1 + 5, self.y1 + 5, self.label)

class Door:
    """Representa una puerta."""

    def __init__(self, x, y, width, height, orientation="horizontal", door_type="swing"):
        self.x = x
        self.y = y
        self.width = width
        self.height = height
        self.orientation = orientation
        self.door_type = door_type

    def draw(self, c):
        """Dibuja una puerta con símbolo arquitectónico."""
        c.setStrokeColor(colors.HexColor("#C8640A"))
        c.setLineWidth(1)

        c.rect(self.x, self.y, self.width, self.height, fill=0)

        if self.door_type == "swing":
            radius = min(self.width, self.height) * 0.7
            c.arc(self.x, self.y, self.x + radius, self.y + radius, 0, 90, fill=0)
        elif self.door_type == "sliding":
            c.setLineWidth(0.5)
            c.line(self.x, self.y + self.height/2, self.x + self.width, self.y + self.height/2)

class Window:
    """Representa una ventana."""

    def __init__(self, x, y, width, height, label=""):
        self.x = x
        self.y = y
        self.width = width
        self.height = height
        self.label = label

    def draw(self, c):
        """Dibuja una ventana con símbolo arquitectónico."""
        c.setStrokeColor(colors.HexColor("#6496C8"))
        c.setLineWidth(2)
        c.setFillColor(colors.HexColor("#E0EAF0"))

        c.rect(self.x, self.y, self.width, self.height, fill=1)

        mid_x = self.x + self.width / 2
        mid_y = self.y + self.height / 2
        c.line(self.x, mid_y, self.x + self.width, mid_y)
        c.line(mid_x, self.y, mid_x, self.y + self.height)

        if self.label:
            c.setFont("Helvetica", 7)
            c.drawString(self.x + 2, self.y + self.height + 2, self.label)

class Space:
    """Representa un espacio (zona)."""

    def __init__(self, x, y, width, height, name, space_type="social", area_m2=0):
        self.x = x
        self.y = y
        self.width = width
        self.height = height
        self.name = name
        self.space_type = space_type
        self.area_m2 = area_m2

    def draw(self, c):
        """Dibuja un espacio con su etiqueta."""
        colors_map = {
            "social": colors.HexColor("#FFF0C8"),
            "private": colors.HexColor("#E8E8E8"),
            "circulation": colors.HexColor("#F5F5F5"),
        }
        fill_color = colors_map.get(self.space_type, colors.white)

        c.setFillColor(fill_color)
        c.setStrokeColor(colors.grey)
        c.setLineWidth(0.5)
        c.rect(self.x, self.y, self.width, self.height, fill=1)

        c.setFont("Helvetica-Bold", 9)
        c.drawString(self.x + 5, self.y + self.height - 15, self.name)

        if self.area_m2 > 0:
            c.setFont("Helvetica", 7)
            c.drawString(self.x + 5, self.y + self.height - 25, f"{self.area_m2} m²")

class Dimension:
    """Representa una cota/dimensión."""

    def __init__(self, x1, y1, x2, y2, label, offset=10):
        self.x1, self.y1 = x1, y1
        self.x2, self.y2 = x2, y2
        self.label = label
        self.offset = offset

    def draw(self, c):
        """Dibuja una cota con líneas y etiqueta."""
        c.setStrokeColor(colors.black)
        c.setLineWidth(0.5)

        c.line(self.x1, self.y1, self.x2, self.y2)

        mid_x = (self.x1 + self.x2) / 2
        mid_y = (self.y1 + self.y2) / 2

        c.setFont("Helvetica", 7)
        c.drawString(mid_x, mid_y + 5, self.label)

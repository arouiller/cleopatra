"""Utilidades para generación de planos arquitectónicos."""

# Constantes de conversión
MM_TO_POINTS = 2.834645669
CM_TO_POINTS = 28.34645669

PAGE_WIDTH = 420 * MM_TO_POINTS
PAGE_HEIGHT = 297 * MM_TO_POINTS

SCALE = 1 / 100

def meters_to_points(meters):
    """Convierte metros a puntos para dibujo."""
    return meters * 100 * SCALE * CM_TO_POINTS

def get_color_by_type(element_type):
    """Retorna color según tipo de elemento arquitectónico."""
    colors = {
        'muro': (0, 0, 0),
        'puerta': (200, 100, 50),
        'ventana': (100, 150, 200),
        'zona_social': (255, 240, 200),
        'zona_privada': (220, 220, 220),
        'agua': (200, 220, 255),
        'electricidad': (255, 200, 0),
    }
    return colors.get(element_type, (0, 0, 0))

def format_dimension(value_meters):
    """Formatea una dimensión para mostrar en el plano."""
    return f"{value_meters:.2f}m"

def calculate_area(width, height):
    """Calcula área en m² dado ancho y alto en metros."""
    return width * height

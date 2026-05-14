"""Punto de entrada para generar los planos."""

from generate_plans import generate_architectural_plans

if __name__ == "__main__":
    pdf_path = generate_architectural_plans()
    print(f"\n[INFO] PDF disponible en: {pdf_path}")

#!/usr/bin/env python3
# -*- coding: utf-8 -*-
"""
Script to extract product data from PDF catalog and convert to JSON format
"""

import json
import re
import sys
from pathlib import Path

try:
    import PyPDF2
    HAS_PYPDF2 = True
except ImportError:
    HAS_PYPDF2 = False
    print("PyPDF2 not installed. Trying pdfplumber...")
    try:
        import pdfplumber
        HAS_PDFPLUMBER = True
    except ImportError:
        HAS_PDFPLUMBER = False
        print("Neither PyPDF2 nor pdfplumber is installed.")
        print("Please install one: pip install PyPDF2 or pip install pdfplumber")
        sys.exit(1)

def extract_text_pypdf2(pdf_path):
    """Extract text using PyPDF2"""
    text = ""
    with open(pdf_path, 'rb') as file:
        pdf_reader = PyPDF2.PdfReader(file)
        for page_num, page in enumerate(pdf_reader.pages):
            print(f"Processing page {page_num + 1}/{len(pdf_reader.pages)}...")
            text += page.extract_text() + "\n"
    return text

def extract_text_pdfplumber(pdf_path):
    """Extract text using pdfplumber with OCR fallback"""
    text = ""
    pages_data = []  # Store data per page
    
    with pdfplumber.open(pdf_path) as pdf:
        total_pages = len(pdf.pages)
        print(f"Total pages: {total_pages}\n")
        
        for page_num, page in enumerate(pdf.pages):
            print(f"Processing page {page_num + 1}/{total_pages}...")
            page_data = {
                'page_num': page_num + 1,
                'text': '',
                'has_text': False
            }
            
            # Try to extract text directly
            page_text = page.extract_text()
            if page_text and page_text.strip():
                page_data['text'] = page_text
                page_data['has_text'] = True
                text += f"\n--- PAGE {page_num + 1} ---\n{page_text}\n"
                print(f"  ✓ Extracted {len(page_text)} characters")
            else:
                # Save page as image for manual review
                try:
                    page_image = page.to_image(resolution=200)
                    image_path = f"page_{page_num + 1:02d}.png"
                    page_image.save(image_path)
                    print(f"  → Saved as image: {image_path}")
                    page_data['image_path'] = image_path
                except Exception as e:
                    print(f"  ✗ Could not save image: {e}")
            
            pages_data.append(page_data)
    
    return text, pages_data

def extract_products(text):
    """Extract product information from text"""
    products = []
    
    # Common patterns for product names (English and Arabic)
    product_patterns = [
        r'(?:Product|Model|Series|Elevator|مصعد|موديل|سلسلة)[\s:]+([^\n]+)',
        r'([A-Z][a-z]+(?:\s+[A-Z][a-z]+)*)\s+(?:Elevator|Series|Model)',
        r'([\u0600-\u06FF]+(?:\s+[\u0600-\u06FF]+)*)\s+(?:مصعد|موديل)',
    ]
    
    # Extract specifications
    spec_patterns = {
        'capacity': r'(?:Capacity|Capacit|سعة)[\s:]+(\d+)\s*(?:kg|كجم)',
        'speed': r'(?:Speed|سرعة)[\s:]+([\d.]+)\s*(?:mps|m/s|م/ث)',
        'travel': r'(?:Travel|سفر|ارتفاع)[\s:]+(\d+)\s*(?:m|م)',
        'people': r'(\d+)\s*(?:people|persons|أشخاص|ركاب)',
    }
    
    lines = text.split('\n')
    current_product = None
    
    for i, line in enumerate(lines):
        line = line.strip()
        if not line:
            continue
            
        # Check if this line contains a product name
        for pattern in product_patterns:
            match = re.search(pattern, line, re.IGNORECASE)
            if match:
                product_name = match.group(1).strip()
                if len(product_name) > 3:  # Filter out very short matches
                    if current_product:
                        products.append(current_product)
                    current_product = {
                        'name_en': product_name,
                        'name_ar': '',
                        'raw_text': line
                    }
                    break
        
        # If we have a current product, try to extract specs
        if current_product:
            for spec_key, spec_pattern in spec_patterns.items():
                match = re.search(spec_pattern, line, re.IGNORECASE)
                if match and spec_key not in current_product:
                    current_product[spec_key] = match.group(1)
    
    if current_product:
        products.append(current_product)
    
    return products

def main():
    pdf_path = r"C:\Users\LENOVO\Desktop\WM-CATALOG UPDATE-don,t use .pdf"
    
    if not Path(pdf_path).exists():
        print(f"PDF file not found: {pdf_path}")
        return
    
    print("=" * 60)
    print("EXTRACTING DATA FROM PDF CATALOG")
    print("=" * 60)
    print()
    
    # Try to extract text
    if HAS_PYPDF2:
        text = extract_text_pypdf2(pdf_path)
        pages_data = []
    elif HAS_PDFPLUMBER:
        text, pages_data = extract_text_pdfplumber(pdf_path)
    else:
        print("No PDF library available")
        return
    
    print(f"\n{'='*60}")
    print(f"Extracted {len(text)} characters of text")
    print(f"Pages with text: {sum(1 for p in pages_data if p.get('has_text', False))}")
    print(f"Pages saved as images: {sum(1 for p in pages_data if 'image_path' in p)}")
    print(f"{'='*60}\n")
    
    # Save raw text for inspection
    with open('extracted_text.txt', 'w', encoding='utf-8') as f:
        f.write(text)
    print("✓ Raw text saved to extracted_text.txt")
    
    # Save pages info
    with open('pages_info.json', 'w', encoding='utf-8') as f:
        json.dump(pages_data, f, ensure_ascii=False, indent=2)
    print("✓ Pages info saved to pages_info.json")
    
    # Extract products
    print("\nExtracting products from text...")
    products = extract_products(text)
    
    print(f"\nFound {len(products)} potential products in text")
    
    # Save to JSON
    output = {
        'categories': [],
        'brands': [],
        'products': products,
        'pages_info': pages_data
    }
    
    with open('extracted_products.json', 'w', encoding='utf-8') as f:
        json.dump(output, f, ensure_ascii=False, indent=2)
    
    print("✓ Results saved to extracted_products.json")
    
    if products:
        print(f"\nFirst few products found:")
        for i, product in enumerate(products[:5]):
            print(f"  {i+1}. {product.get('name_en', 'N/A')}")
    else:
        print("\n⚠ No products found in extracted text.")
        print("  The PDF appears to be image-based.")
        print("  Images saved for manual review.")

if __name__ == '__main__':
    main()


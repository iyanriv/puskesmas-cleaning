# Script to generate a high quality SVG Use Case Diagram for SIM Kebersihan Puskesmas
import os

svg_content = """<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1600 2100" width="1600" height="2100" style="background-color: #ffffff; font-family: 'Segoe UI', Arial, sans-serif;">
  <defs>
    <marker id="arrow" viewBox="0 0 10 10" refX="9" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
      <path d="M 0 1 L 10 5 L 0 9 z" fill="#00796B" />
    </marker>
    <filter id="shadow" x="-5%" y="-5%" width="110%" height="110%">
      <feDropShadow dx="2" dy="2" stdDeviation="3" flood-opacity="0.15"/>
    </filter>
    <linearGradient id="ucGrad" x1="0%" y1="0%" x2="0%" y2="100%">
      <stop offset="0%" stop-color="#E0F2F1"/>
      <stop offset="100%" stop-color="#B2DFDB"/>
    </linearGradient>
    <linearGradient id="incGrad" x1="0%" y1="0%" x2="0%" y2="100%">
      <stop offset="0%" stop-color="#FFF8E1"/>
      <stop offset="100%" stop-color="#FFE082"/>
    </linearGradient>
  </defs>

  <!-- Title Header -->
  <rect x="50" y="25" width="1500" height="60" rx="8" fill="#004D40" />
  <text x="800" y="62" text-anchor="middle" font-size="22" font-weight="bold" fill="#FFFFFF">USE CASE DIAGRAM — SIM KEBERSIHAN (SIKAP BERSIH) PUSKESMAS CEMPAKA PUTIH</text>

  <!-- System Boundary -->
  <rect x="360" y="110" width="880" height="1930" rx="15" fill="#FAFAFA" stroke="#00796B" stroke-width="2.5" />
  <rect x="360" y="110" width="880" height="42" rx="15" fill="#00796B" />
  <rect x="360" y="130" width="880" height="22" fill="#00796B" />
  <text x="800" y="138" text-anchor="middle" font-size="16" font-weight="bold" fill="#FFFFFF">Sistem Informasi SIKAP Bersih</text>

  <!-- STICK FIGURE MACRO FUNCTION IN SVG -->
  <!-- ACTORS ON LEFT -->
  <!-- Administrator -->
  <g id="actor_admin" transform="translate(140, 420)">
    <circle cx="50" cy="25" r="18" fill="#FFFFFF" stroke="#004D40" stroke-width="2.5"/>
    <line x1="50" y1="43" x2="50" y2="95" stroke="#004D40" stroke-width="2.5"/>
    <line x1="15" y1="60" x2="85" y2="60" stroke="#004D40" stroke-width="2.5"/>
    <line x1="50" y1="95" x2="20" y2="145" stroke="#004D40" stroke-width="2.5"/>
    <line x1="50" y1="95" x2="80" y2="145" stroke="#004D40" stroke-width="2.5"/>
    <rect x="-10" y="155" width="120" height="30" rx="5" fill="#004D40"/>
    <text x="50" y="175" text-anchor="middle" font-size="14" font-weight="bold" fill="#FFFFFF">Administrator</text>
  </g>

  <!-- Supervisor -->
  <g id="actor_spv" transform="translate(140, 1150)">
    <circle cx="50" cy="25" r="18" fill="#FFFFFF" stroke="#00796B" stroke-width="2.5"/>
    <line x1="50" y1="43" x2="50" y2="95" stroke="#00796B" stroke-width="2.5"/>
    <line x1="15" y1="60" x2="85" y2="60" stroke="#00796B" stroke-width="2.5"/>
    <line x1="50" y1="95" x2="20" y2="145" stroke="#00796B" stroke-width="2.5"/>
    <line x1="50" y1="95" x2="80" y2="145" stroke="#00796B" stroke-width="2.5"/>
    <rect x="-10" y="155" width="120" height="30" rx="5" fill="#00796B"/>
    <text x="50" y="175" text-anchor="middle" font-size="14" font-weight="bold" fill="#FFFFFF">Supervisor</text>
  </g>

  <!-- ACTORS ON RIGHT -->
  <!-- Petugas Gudang -->
  <g id="actor_gudang" transform="translate(1360, 480)">
    <circle cx="50" cy="25" r="18" fill="#FFFFFF" stroke="#D84315" stroke-width="2.5"/>
    <line x1="50" y1="43" x2="50" y2="95" stroke="#D84315" stroke-width="2.5"/>
    <line x1="15" y1="60" x2="85" y2="60" stroke="#D84315" stroke-width="2.5"/>
    <line x1="50" y1="95" x2="20" y2="145" stroke="#D84315" stroke-width="2.5"/>
    <line x1="50" y1="95" x2="80" y2="145" stroke="#D84315" stroke-width="2.5"/>
    <rect x="-20" y="155" width="140" height="30" rx="5" fill="#D84315"/>
    <text x="50" y="175" text-anchor="middle" font-size="14" font-weight="bold" fill="#FFFFFF">Petugas Gudang</text>
  </g>

  <!-- Cleaning Service -->
  <g id="actor_cs" transform="translate(1360, 1100)">
    <circle cx="50" cy="25" r="18" fill="#FFFFFF" stroke="#0277BD" stroke-width="2.5"/>
    <line x1="50" y1="43" x2="50" y2="95" stroke="#0277BD" stroke-width="2.5"/>
    <line x1="15" y1="60" x2="85" y2="60" stroke="#0277BD" stroke-width="2.5"/>
    <line x1="50" y1="95" x2="20" y2="145" stroke="#0277BD" stroke-width="2.5"/>
    <line x1="50" y1="95" x2="80" y2="145" stroke="#0277BD" stroke-width="2.5"/>
    <rect x="-20" y="155" width="140" height="30" rx="5" fill="#0277BD"/>
    <text x="50" y="175" text-anchor="middle" font-size="14" font-weight="bold" fill="#FFFFFF">Cleaning Service</text>
  </g>

  <!-- PJ Lantai (Publik) -->
  <g id="actor_pj" transform="translate(1360, 1750)">
    <circle cx="50" cy="25" r="18" fill="#FFFFFF" stroke="#4527A0" stroke-width="2.5"/>
    <line x1="50" y1="43" x2="50" y2="95" stroke="#4527A0" stroke-width="2.5"/>
    <line x1="15" y1="60" x2="85" y2="60" stroke="#4527A0" stroke-width="2.5"/>
    <line x1="50" y1="95" x2="20" y2="145" stroke="#4527A0" stroke-width="2.5"/>
    <line x1="50" y1="95" x2="80" y2="145" stroke="#4527A0" stroke-width="2.5"/>
    <rect x="-25" y="155" width="150" height="30" rx="5" fill="#4527A0"/>
    <text x="50" y="175" text-anchor="middle" font-size="14" font-weight="bold" fill="#FFFFFF">PJ Lantai (Publik)</text>
  </g>

  <!-- USE CASES DEFINITION -->
  <!-- Helper function style: ellipse center cx, cy, rx=135, ry=25 -->
"""

# Let's map coordinates for the 21 use cases + 3 sub/included use cases
# Center column: x=800 (or left-center x=600, right-center x=1000)
# Let's place them vertically spaced evenly
use_cases = [
    # Top Common
    (1, "UC-01: Login dan logout", 800, 190),
    (2, "UC-02: Melihat dashboard", 800, 260),
    
    # Admin Master (Left column x=580)
    (3, "UC-03: Mengelola data pengguna", 580, 340),
    (4, "UC-04: Mengelola data area", 580, 420),
    (5, "UC-05: Mengelola data jenis pekerjaan", 580, 500),
    
    # Gudang Master & Mutasi (Right column x=1020)
    (13, "UC-13: Mengelola data barang", 1020, 360),
    (14, "UC-14: Mencatat mutasi stok barang", 1020, 440),
    
    # Permintaan Barang Cycle
    (10, "UC-10: Mengajukan permintaan barang", 980, 550),
    ("inc_katalog", "«include» Pilih Barang & Keranjang", 1050, 630),
    (11, "UC-11: Menyetujui / menolak permintaan barang", 650, 600),
    (12, "UC-12: Memproses permintaan barang", 1020, 720),
    
    # Tugas Mingguan CS
    (6, "UC-06: Mengisi tugas mingguan", 980, 810),
    ("inc_foto", "«include» Foto Before & After (GPS)", 1050, 890),
    (7, "UC-07: Memverifikasi tugas mingguan", 620, 810),
    
    # Operan Shift
    (8, "UC-08: Mengisi operan shift", 980, 980),
    (9, "UC-09: Menerima operan shift", 980, 1070),
    ("ext_eskalasi", "«extend» Eskalasi ke Shift Berikutnya", 1050, 1150),
    
    # Bank Sampah
    (16, "UC-16: Mencatat setoran sampah", 980, 1240),
    (17, "UC-17: Memvalidasi setoran sampah", 620, 1240),
    
    # Laporan Stok
    (15, "UC-15: Melihat laporan stok & pemakaian", 750, 1340),
    
    # Penilaian PJ Lantai
    (18, "UC-18: Membagikan tautan formulir penilaian", 620, 1450),
    (19, "UC-19: Mengisi formulir penilaian", 980, 1540),
    (20, "UC-20: Melihat hasil penilaian kinerja", 620, 1630),
    
    # Laporan Terpadu
    (21, "UC-21: Melihat laporan terpadu", 620, 1750),
]

# We will write lines to connect actors and use cases
lines = []

# Admin connections (x=240, y=500 approx)
admin_pt = (240, 500)
admin_targets = [1, 2, 3, 4, 5, 7, 11, 12, 13, 14, 15, 17, 18, 20, 21]

# SPV connections (x=240, y=1230 approx)
spv_pt = (240, 1230)
spv_targets = [1, 2, 7, 11, 15, 17, 18, 20, 21]

# Gudang connections (x=1360, y=560)
gdg_pt = (1360, 560)
gdg_targets = [1, 2, 12, 13, 14, 15]

# CS connections (x=1360, y=1180)
cs_pt = (1360, 1180)
cs_targets = [1, 2, 6, 8, 9, 10, 16]

# PJ connections (x=1360, y=1830)
pj_pt = (1360, 1830)
pj_targets = [19]

uc_dict = {}
for item in use_cases:
    uc_dict[item[0]] = (item[2], item[3])

# Generate lines
def add_connections(actor_pt, targets, color="#78909C", stroke_w=1.2):
    res = []
    for t in targets:
        dest = uc_dict[t]
        res.append(f'<line x1="{actor_pt[0]}" y1="{actor_pt[1]}" x2="{dest[0]}" y2="{dest[1]}" stroke="{color}" stroke-width="{stroke_w}" opacity="0.75" />')
    return res

svg_lines = []
svg_lines.extend(add_connections(admin_pt, admin_targets, "#004D40", 1.2))
svg_lines.extend(add_connections(spv_pt, spv_targets, "#00796B", 1.2))
svg_lines.extend(add_connections(gdg_pt, gdg_targets, "#D84315", 1.2))
svg_lines.extend(add_connections(cs_pt, cs_targets, "#0277BD", 1.2))
svg_lines.extend(add_connections(pj_pt, pj_targets, "#4527A0", 1.5))

# Generate includes/extends arrows
dashed_relations = [
    # (from, to, text, is_extend)
    (6, "inc_foto", "«include»", False),
    (10, "inc_katalog", "«include»", False),
    ("ext_eskalasi", 9, "«extend»", True),
]

svg_relations = []
for r in dashed_relations:
    src = uc_dict[r[0]]
    dst = uc_dict[r[1]]
    mid_x = (src[0] + dst[0]) / 2 + 30
    mid_y = (src[1] + dst[1]) / 2 - 5
    svg_relations.append(f'<line x1="{src[0]}" y1="{src[1]}" x2="{dst[0]}" y2="{dst[1]}" stroke="#00796B" stroke-width="1.8" stroke-dasharray="6,4" marker-end="url(#arrow)" />')
    svg_relations.append(f'<text x="{mid_x}" y="{mid_y}" font-size="11" font-weight="bold" fill="#004D40">{r[2]}</text>')

# Generate ellipses
svg_ellipses = []
for item in use_cases:
    code = item[0]
    name = item[1]
    cx = item[2]
    cy = item[3]
    
    is_sub = str(code).startswith("inc_") or str(code).startswith("ext_")
    grad = "incGrad" if is_sub else "ucGrad"
    stroke_c = "#F57F17" if is_sub else "#004D40"
    rx = 135 if not is_sub else 125
    ry = 28 if not is_sub else 24
    
    svg_ellipses.append(f'<g filter="url(#shadow)">')
    svg_ellipses.append(f'  <ellipse cx="{cx}" cy="{cy}" rx="{rx}" ry="{ry}" fill="url(#{grad})" stroke="{stroke_c}" stroke-width="1.6" />')
    svg_ellipses.append(f'  <text x="{cx}" y="{cy + 5}" text-anchor="middle" font-size="12" font-weight="bold" fill="#00332c">{name}</text>')
    svg_ellipses.append(f'</g>')

svg_full = svg_content + "\n  <!-- Lines -->\n  " + "\n  ".join(svg_lines) + "\n  <!-- Dashed Relations -->\n  " + "\n  ".join(svg_relations) + "\n  <!-- Ellipses -->\n  " + "\n  ".join(svg_ellipses) + "\n</svg>"

output_svg_path = os.path.abspath("usecase_diagram_sikap_bersih.svg")
with open(output_svg_path, "w", encoding="utf-8") as f:
    f.write(svg_full)

print(f"SVG generated successfully at: {output_svg_path}")

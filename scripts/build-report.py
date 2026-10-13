from pathlib import Path
from xml.sax.saxutils import escape
from reportlab.pdfbase import pdfmetrics
from reportlab.pdfbase.ttfonts import TTFont
from reportlab.lib import colors
from reportlab.lib.pagesizes import A4
from reportlab.lib.styles import getSampleStyleSheet, ParagraphStyle
from reportlab.platypus import SimpleDocTemplate, Paragraph, Spacer, PageBreak
from reportlab.graphics.shapes import Drawing, Rect, String, Line, Polygon

root = Path(__file__).resolve().parents[1]
pdfmetrics.registerFont(TTFont('Report', r'C:\Windows\Fonts\arial.ttf'))
pdfmetrics.registerFont(TTFont('ReportBold', r'C:\Windows\Fonts\arialbd.ttf'))
styles = getSampleStyleSheet()
styles.add(ParagraphStyle(name='ReportBody',fontName='Report',fontSize=10.5,leading=15,spaceAfter=8,textColor=colors.HexColor('#24342d')))
styles.add(ParagraphStyle(name='ReportHeading',fontName='ReportBold',fontSize=15,leading=20,spaceBefore=14,spaceAfter=10,keepWithNext=True,textColor=colors.HexColor('#226255')))
styles.add(ParagraphStyle(name='ReportTitle',fontName='ReportBold',fontSize=24,leading=30,spaceAfter=20,textColor=colors.HexColor('#226255')))
output=root/'output/pdf/ikutoys-microservices-report.pdf'
output.parent.mkdir(parents=True,exist_ok=True)
story=[]
def architecture_diagram():
    drawing=Drawing(510,175)
    def box(x,y,w,label,database=False):
        drawing.add(Rect(x,y,w,24,rx=4,ry=4,strokeColor=colors.HexColor('#226255'),
            fillColor=colors.HexColor('#edf5f0') if database else colors.white,strokeWidth=.8))
        drawing.add(String(x+w/2,y+8,label,fontName='Report',fontSize=10,textAnchor='middle'))
    def arrow(x1,y1,x2,y2):
        drawing.add(Line(x1,y1,x2,y2,strokeColor=colors.HexColor('#52655c'),strokeWidth=.8))
        dx=x2-x1;dy=y2-y1;length=(dx*dx+dy*dy)**.5;dx/=length;dy/=length
        drawing.add(Polygon([x2,y2,x2-dx*5-dy*2,y2-dy*5+dx*2,x2-dx*5+dy*2,y2-dy*5-dx*2],fillColor=colors.HexColor('#52655c'),strokeWidth=0))
    box(212,145,86,'Mağaza');box(192,105,126,'Nginx Gateway');arrow(255,145,255,129)
    for x,service,db in [(20,'User/Auth','user_db'),(185,'Product','product_db'),(350,'Order','order_db')]:
        box(x,60,140,service);box(x,20,140,db,True);arrow(255,105,x+70,84);arrow(x+70,60,x+70,44)
    drawing.add(String(255,2,'Asenkron iş akışı: Product ↔ RabbitMQ ↔ Order',fontName='Report',fontSize=9,textAnchor='middle'))
    return drawing
for block in (root/'docs/microservices-report.md').read_text(encoding='utf-8').split('\n\n'):
    if not block.strip():continue
    style='ReportTitle' if block.startswith('# ') else 'ReportHeading' if block.startswith('## ') else 'ReportBody'
    if block.startswith(('## IV.','## VI.')):story.append(PageBreak())
    content=block.removeprefix('## ').removeprefix('# ').replace('`','')
    story.append(Paragraph(escape(content),styles[style]))
    if block.startswith('## IV.'):
        story.append(architecture_diagram());story.append(Spacer(1,10))
def footer(canvas,doc):
    canvas.setFont('Report',9);canvas.setFillColor(colors.HexColor('#52655c'))
    canvas.drawString(42,26,'IkuToys | Servise Dayalı Yazılım | 13 Ekim 2026')
    canvas.drawRightString(A4[0]-42,26,str(doc.page))
SimpleDocTemplate(str(output),pagesize=A4,rightMargin=42,leftMargin=42,topMargin=42,bottomMargin=45).build(story,onFirstPage=footer,onLaterPages=footer)
print(output)

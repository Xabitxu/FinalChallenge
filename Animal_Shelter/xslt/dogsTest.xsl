<?xml version="1.0" encoding="UTF-8"?>

<xsl:stylesheet xmlns:xsl="http://www.w3.org/1999/XSL/Transform" version="1.0">
    <xsl:output method="html"/>

    <xsl:template match="/">
        <html>
            <head>
                <title>animal.xsl</title>
            </head>
            <body>               
                <h1>DOGS</h1>
                <xsl:for-each select="animal_shelter/pets/dogs/dog">                    
                    <div class="mascota">                            
                        <img>
                            <xsl:attribute name="src">
                                <xsl:value-of select="picture/@src"/>
                            </xsl:attribute>
                            <xsl:attribute name="alt">Imagen no disponible</xsl:attribute>
                            <xsl:attribute name="width">100</xsl:attribute>
                        </img>
                        <div class="nombre"><a href="PG_Formulario.html">☙ <xsl:value-of select="name"/> ❧</a></div>
                        <div class="adopcion">
                            <div class="nombre"><a href="PG_Formulario.html">☙ Breed: ❧</a></div>
                            <div class="nombre"><a href="PG_Formulario.html"> <xsl:value-of select="breed"/> </a></div>
                        </div>
                        <div class="adopcion">    
                            <div class="nombre"><a href="PG_Formulario.html">☙ Gender: ❧</a></div>    
                            <div class="nombre"><a href="PG_Formulario.html"> <xsl:value-of select="sex"/> </a></div>
                        </div>
                        <div class="adopcion">    
                            <div class="nombre"><a href="PG_Formulario.html">☙ Age: ❧</a></div>
                            <div class="nombre"><a href="PG_Formulario.html"> <xsl:value-of select="age"/> </a></div>                            
                        </div>
                    </div>                        
                    <br/>
                </xsl:for-each>
            </body>
        </html>
    </xsl:template>

</xsl:stylesheet>
<?xml version="1.0" encoding="UTF-8"?>

<xsl:stylesheet xmlns:xsl="http://www.w3.org/1999/XSL/Transform" version="1.0">
    <xsl:output method="html"/>
    <xsl:param name="code"/>

    <xsl:template match="/">
        <html>
            <head>
                <title>Mostrar Pet</title>
            </head>
            <body>
                <!-- Perros -->
                <xsl:for-each select="animal_shelterXML/pets/dogs/dog[@code=$code]">
                    <xsl:call-template name="showAnimal"/>
                </xsl:for-each>

                <!-- Gatos -->
                <xsl:for-each select="animal_shelterXML/pets/cats/cat[@code=$code]">
                    <xsl:call-template name="showAnimal"/>
                </xsl:for-each>
            </body>
        </html>
    </xsl:template>

    <xsl:template name="showAnimal">
        <table border="1">
            <tr>
                <th>Pet Nº</th>
                <td colspan="2">
                    <xsl:value-of select="@code"/>
                </td>
            </tr>
            <tr>
                <td rowspan="4">
                    <img>
                        <xsl:attribute name="src">
                            <xsl:value-of select="picture/@src"/>
                        </xsl:attribute>
                        <xsl:attribute name="alt">Imagen no disponible</xsl:attribute>
                        <xsl:attribute name="width">100</xsl:attribute>
                    </img>
                </td>
                <th>Name:</th>
                <td colspan="2">
                    <xsl:value-of select="name"/>
                </td>
            </tr>
            <tr>
                <th>Breed:</th>
                <td colspan="2">
                    <xsl:value-of select="breed"/>
                </td>
            </tr>
            <tr>
                <th>Gender:</th>
                <td colspan="2">
                    <xsl:value-of select="gender"/>
                </td>
            </tr>
            <tr>
                <th>Age:</th>
                <td colspan="2">
                    <xsl:value-of select="age"/>
                </td>
            </tr>
        </table>
    </xsl:template>
</xsl:stylesheet>
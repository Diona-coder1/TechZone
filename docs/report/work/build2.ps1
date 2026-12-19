$ErrorActionPreference = 'Stop'
$work = Split-Path -Parent $MyInvocation.MyCommand.Path
$repo = (Resolve-Path (Join-Path $work '..\..')).Path
$tpl = Join-Path $work 'tpl'
$utf8 = [Text.Encoding]::UTF8
$noBom = New-Object System.Text.UTF8Encoding($false)

$content = [IO.File]::ReadAllText((Join-Path $work 'content.txt'), $utf8)
$docPath = Join-Path $tpl 'word\document.xml'
$relsPath = Join-Path $tpl 'word\_rels\document.xml.rels'
$doc = [IO.File]::ReadAllText($docPath, $utf8)

# Body starts at the first Heading 1 (Abstrakti); cover and TOC are kept.
$m = [regex]::Match($doc, '<w:pStyle\s+w:val="Heading1"\s*/>')
if (-not $m.Success) { throw 'Heading1 not found in template' }
$h1 = $m.Index
$bodyStart = [Math]::Max($doc.LastIndexOf('<w:p ', $h1), $doc.LastIndexOf('<w:p>', $h1))
$sect = $doc.LastIndexOf('<w:sectPr')
$prefix = $doc.Substring(0, $bodyStart)
$suffix = $doc.Substring($sect)

function Esc([string]$s) { return $s.Replace('&', '&amp;').Replace('<', '&lt;').Replace('>', '&gt;') }

function Para([string]$style, [string]$text, [string]$jc, [bool]$bold, [int]$size, [bool]$keepNext, [bool]$mono) {
    $ppr = ''
    if ($style) { $ppr += "<w:pStyle w:val=`"$style`"/>" }
    if ($keepNext) { $ppr += '<w:keepNext/>' }
    if (-not $style -and -not $mono) { $ppr += '<w:spacing w:after="120" w:line="276" w:lineRule="auto"/>' }
    if ($mono) { $ppr += '<w:spacing w:after="0" w:line="240" w:lineRule="auto"/>' }
    if ($jc) { $ppr += "<w:jc w:val=`"$jc`"/>" }
    $rpr = ''
    if ($mono) { $rpr += '<w:rFonts w:ascii="Consolas" w:hAnsi="Consolas" w:cs="Consolas"/>' }
    if ($bold) { $rpr += '<w:b/>' }
    if ($size -gt 0) { $rpr += "<w:sz w:val=`"$size`"/><w:szCs w:val=`"$size`"/>" }
    $rprXml = if ($rpr) { "<w:rPr>$rpr</w:rPr>" } else { '' }
    return "<w:p><w:pPr>$ppr</w:pPr><w:r>$rprXml<w:t xml:space=`"preserve`">$(Esc $text)</w:t></w:r></w:p>"
}

function Table([string[]]$rows) {
    $total = 9360
    $cols = ($rows[0].Split('|') | Select-Object -Skip 1).Count
    $w = [int][Math]::Floor($total / $cols)
    $grid = ''
    for ($c = 0; $c -lt $cols; $c++) { $grid += "<w:gridCol w:w=`"$w`"/>" }
    $border = '<w:{0} w:val="single" w:sz="4" w:space="0" w:color="7F7F7F"/>'
    $borders = ('top', 'left', 'bottom', 'right', 'insideH', 'insideV' | ForEach-Object { $border -f $_ }) -join ''
    $xml = "<w:tbl><w:tblPr><w:tblW w:w=`"$total`" w:type=`"dxa`"/><w:tblBorders>$borders</w:tblBorders><w:tblLayout w:type=`"fixed`"/><w:tblCellMar><w:left w:w=`"70`" w:type=`"dxa`"/><w:right w:w=`"70`" w:type=`"dxa`"/></w:tblCellMar></w:tblPr><w:tblGrid>$grid</w:tblGrid>"
    for ($r = 0; $r -lt $rows.Count; $r++) {
        $cells = $rows[$r].Split('|') | Select-Object -Skip 1
        $isHeader = ($r -eq 0)
        $trPr = if ($isHeader) { '<w:trPr><w:tblHeader/></w:trPr>' } else { '' }
        $xml += "<w:tr>$trPr"
        foreach ($cell in $cells) {
            $shd = if ($isHeader) { '<w:shd w:val="clear" w:color="auto" w:fill="D9E2F3"/>' } else { '' }
            $xml += "<w:tc><w:tcPr><w:tcW w:w=`"$w`" w:type=`"dxa`"/>$shd</w:tcPr>"
            $xml += (Para $null $cell 'left' $isHeader 18 $false $false).Replace('<w:spacing w:after="120" w:line="276" w:lineRule="auto"/>', '<w:spacing w:before="20" w:after="20"/>')
            $xml += '</w:tc>'
        }
        $xml += '</w:tr>'
    }
    $xml += '</w:tbl>'
    return $xml + '<w:p><w:pPr><w:spacing w:after="60"/></w:pPr></w:p>'
}

# Relationship for an image, added once per file. Returns the relationship id.
$rels = [IO.File]::ReadAllText($relsPath, $utf8)
function ImageRel([string]$fileName) {
    $script:rels = [IO.File]::ReadAllText($relsPath, $utf8)
    $id = 'rIdImg' + ($fileName -replace '[^A-Za-z0-9]', '')
    if ($script:rels -notmatch ('Id="' + $id + '"')) {
        $new = "<Relationship Id=`"$id`" Type=`"http://schemas.openxmlformats.org/officeDocument/2006/relationships/image`" Target=`"media/$fileName`"/>"
        $script:rels = $script:rels.Replace('</Relationships>', $new + '</Relationships>')
        [IO.File]::WriteAllText($relsPath, $script:rels, $noBom)
    }
    $dest = Join-Path $tpl ('word\media\' + $fileName)
    if (-not (Test-Path $dest)) { Copy-Item (Join-Path $work ('..\..\screenshots\web\' + $fileName)) $dest }
    return $id
}

$figNo = 0
function Figure([string]$fileName, [string]$caption, [string]$explain) {
    $script:figNo++
    $rid = ImageRel $fileName
    $cx = 5486400
    $cy = 3857625
    $n = 1000 + $script:figNo
    $pic = "<w:p><w:pPr><w:keepNext/><w:spacing w:before=`"120`" w:after=`"60`"/><w:jc w:val=`"center`"/></w:pPr><w:r><w:drawing><wp:inline distT=`"0`" distB=`"0`" distL=`"0`" distR=`"0`"><wp:extent cx=`"$cx`" cy=`"$cy`"/><wp:docPr id=`"$n`" name=`"Figura $($script:figNo)`"/><wp:cNvGraphicFramePr><a:graphicFrameLocks noChangeAspect=`"1`"/></wp:cNvGraphicFramePr><a:graphic><a:graphicData uri=`"http://schemas.openxmlformats.org/drawingml/2006/picture`"><pic:pic><pic:nvPicPr><pic:cNvPr id=`"$n`" name=`"$fileName`"/><pic:cNvPicPr/></pic:nvPicPr><pic:blipFill><a:blip r:embed=`"$rid`"/><a:stretch><a:fillRect/></a:stretch></pic:blipFill><pic:spPr><a:xfrm><a:off x=`"0`" y=`"0`"/><a:ext cx=`"$cx`" cy=`"$cy`"/></a:xfrm><a:prstGeom prst=`"rect`"><a:avLst/></a:prstGeom></pic:spPr></pic:pic></a:graphicData></a:graphic></wp:inline></w:drawing></w:r></w:p>"
    return $pic + (Para $null $caption 'center' $true 20 $true $false) + (Para $null $explain 'both' $false 0 $false $false)
}

$body = New-Object System.Text.StringBuilder
$lines = $content -split "`r?`n"
$i = 0
while ($i -lt $lines.Count) {
    $l = $lines[$i]
    if ($l.Trim() -eq '') { $i++; continue }
    if ($l.StartsWith('H1|')) { [void]$body.Append((Para 'Heading1' $l.Substring(3) $null $false 0 $false $false)); $i++; continue }
    if ($l.StartsWith('H2|')) { [void]$body.Append((Para 'Heading2' $l.Substring(3) $null $false 0 $false $false)); $i++; continue }
    if ($l.StartsWith('CAP|')) { [void]$body.Append((Para $null $l.Substring(4) 'left' $true 20 $true $false)); $i++; continue }
    if ($l.StartsWith('P|')) { [void]$body.Append((Para $null $l.Substring(2) 'both' $false 0 $false $false)); $i++; continue }
    if ($l.StartsWith('IMG|')) {
        $f = $l.Split('|')
        [void]$body.Append((Figure $f[1] $f[2] $f[3])); $i++; continue
    }
    if ($l.StartsWith('RAW|')) {
        $rawPath = Join-Path $work $l.Substring(4)
        foreach ($rl in [IO.File]::ReadAllLines($rawPath, $utf8)) {
            [void]$body.Append((Para $null $rl 'left' $false 16 $false $true))
        }
        $i++; continue
    }
    if ($l.StartsWith('T|')) {
        $rows = New-Object System.Collections.Generic.List[string]
        $rows.Add($l)
        $i++
        while ($i -lt $lines.Count -and $lines[$i].StartsWith('R|')) { $rows.Add($lines[$i]); $i++ }
        [void]$body.Append((Table ($rows.ToArray() -replace '^R\|', 'T|')))
        continue
    }
    throw "Unknown line at $($i + 1): $l"
}

[IO.File]::WriteAllText($docPath, $prefix + $body.ToString() + $suffix, $noBom)

# Validate the XML before packing.
[xml]$check = [IO.File]::ReadAllText($docPath, $utf8)
[xml]$checkRels = [IO.File]::ReadAllText($relsPath, $utf8)
Write-Output "Body rebuilt, figures=$figNo"

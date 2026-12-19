$ErrorActionPreference = 'Stop'
Add-Type -AssemblyName System.Drawing
$work = Split-Path -Parent $MyInvocation.MyCommand.Path
$repo = (Resolve-Path (Join-Path $work '..\..')).Path
$tpl = Join-Path $work 'tpl'
$utf8 = [Text.Encoding]::UTF8
$noBom = New-Object System.Text.UTF8Encoding($false)

$content = [IO.File]::ReadAllText([IO.Path]::Combine($work, 'content2.txt'), $utf8)
$docPath = [IO.Path]::Combine($tpl, 'word', 'document.xml')
$relsPath = [IO.Path]::Combine($tpl, 'word', '_rels', 'document.xml.rels')
$ctPath = [IO.Path]::Combine($tpl, '[Content_Types].xml')
$doc = [IO.File]::ReadAllText($docPath, $utf8)

# Body starts at the first Heading 1 (Abstrakti); cover, TOC and page break are kept.
$m = [regex]::Match($doc, '<w:pStyle\s+w:val="Heading1"\s*/>')
if (-not $m.Success) { throw 'Heading1 not found in template' }
$h1 = $m.Index
$bodyStart = [Math]::Max($doc.LastIndexOf('<w:p ', $h1), $doc.LastIndexOf('<w:p>', $h1))
$sect = $doc.LastIndexOf('<w:sectPr')
$prefix = $doc.Substring(0, $bodyStart)
$suffix = $doc.Substring($sect)

# Content types: jpg must be declared for the Burp screenshots.
$ct = [IO.File]::ReadAllText($ctPath, $utf8)
if ($ct -notmatch 'Extension="jpg"') {
    $ct = $ct.Replace('<Default ContentType="image/png" Extension="png"/>', '<Default ContentType="image/png" Extension="png"/><Default ContentType="image/jpeg" Extension="jpg"/>')
    [IO.File]::WriteAllText($ctPath, $ct, $noBom)
}

$script:bmId = 100
$script:docId = 2000
$script:figN = 0
$script:tabN = 0
$script:figs = New-Object System.Collections.Generic.List[object]
$script:tabs = New-Object System.Collections.Generic.List[object]
$script:refsUsed = @{}
$script:urlN = 0
$script:urlRels = New-Object System.Collections.Generic.List[string]

function Esc([string]$s) { return $s.Replace('&', '&amp;').Replace('<', '&lt;').Replace('>', '&gt;') }

function Run([string]$text, [bool]$bold, [int]$size, [bool]$italic, [string]$color) {
    $rpr = ''
    if ($bold) { $rpr += '<w:b/>' }
    if ($italic) { $rpr += '<w:i/>' }
    if ($color) { $rpr += "<w:color w:val=`"$color`"/>" }
    if ($size -gt 0) { $rpr += "<w:sz w:val=`"$size`"/><w:szCs w:val=`"$size`"/>" }
    $rprXml = if ($rpr) { "<w:rPr>$rpr</w:rPr>" } else { '' }
    return "<w:r>$rprXml<w:t xml:space=`"preserve`">$(Esc $text)</w:t></w:r>"
}

function LinkRun([string]$text, [string]$anchor, [string]$rid, [int]$size) {
    $sz = if ($size -gt 0) { "<w:sz w:val=`"$size`"/><w:szCs w:val=`"$size`"/>" } else { '' }
    $inner = "<w:r><w:rPr><w:color w:val=`"0563C1`"/>$sz<w:u w:val=`"single`"/></w:rPr><w:t xml:space=`"preserve`">$(Esc $text)</w:t></w:r>"
    if ($anchor) { return "<w:hyperlink w:anchor=`"$anchor`" w:history=`"1`">$inner</w:hyperlink>" }
    return "<w:hyperlink r:id=`"$rid`" w:history=`"1`">$inner</w:hyperlink>"
}

# Plain paragraph with clickable citations such as [3].
function Para([string]$style, [string]$text, [string]$jc, [bool]$bold, [int]$size, [bool]$keepNext) {
    $ppr = ''
    if ($style) { $ppr += "<w:pStyle w:val=`"$style`"/>" }
    if ($keepNext) { $ppr += '<w:keepNext/>' }
    if (-not $style) { $ppr += '<w:spacing w:after="120" w:line="276" w:lineRule="auto"/>' }
    if ($jc) { $ppr += "<w:jc w:val=`"$jc`"/>" }
    $runs = ''
    foreach ($tok in [regex]::Split($text, '(\[\d+\])')) {
        if ($tok -eq '') { continue }
        if ($tok -match '^\[(\d+)\]$') { $runs += (LinkRun $tok "ref_$($Matches[1])" $null $size) }
        else { $runs += (Run $tok $bold $size $false $null) }
    }
    return "<w:p><w:pPr>$ppr</w:pPr>$runs</w:p>"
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
        $trPr = if ($isHeader) { '<w:trPr><w:cantSplit/><w:tblHeader/></w:trPr>' } else { '<w:trPr><w:cantSplit/></w:trPr>' }
        $xml += "<w:tr>$trPr"
        foreach ($cell in $cells) {
            $shd = if ($isHeader) { '<w:shd w:val="clear" w:color="auto" w:fill="D9E2F3"/>' } else { '' }
            $xml += "<w:tc><w:tcPr><w:tcW w:w=`"$w`" w:type=`"dxa`"/>$shd</w:tcPr>"
            $xml += "<w:p><w:pPr><w:spacing w:before=`"20`" w:after=`"20`"/></w:pPr>$(Run $cell $isHeader 18 $false $null)</w:p>"
            $xml += '</w:tc>'
        }
        $xml += '</w:tr>'
    }
    $xml += '</w:tbl>'
    return $xml + '<w:p><w:pPr><w:spacing w:after="60"/></w:pPr></w:p>'
}

function ImageRel([string]$fileName) {
    $id = 'rIdImg' + ($fileName -replace '[^A-Za-z0-9]', '')
    $rels = [IO.File]::ReadAllText($relsPath, $utf8)
    if ($rels -notmatch ('Id="' + $id + '"')) {
        $new = "<Relationship Id=`"$id`" Type=`"http://schemas.openxmlformats.org/officeDocument/2006/relationships/image`" Target=`"media/$fileName`"/>"
        $rels = $rels.Replace('</Relationships>', $new + '</Relationships>')
        [IO.File]::WriteAllText($relsPath, $rels, $noBom)
    }
    $folder = if ($fileName.StartsWith('W')) { 'web' } else { 'burp' }
    $src = [IO.Path]::Combine($work, '..', '..', 'screenshots', $folder, $fileName)
    $dest = [IO.Path]::Combine($tpl, 'word', 'media', $fileName)
    if (-not (Test-Path $dest)) { Copy-Item $src $dest }
    return @{ id = $id; src = $src }
}

function ExternalRel([string]$url) {
    $script:urlN++
    $id = "rIdUrl$($script:urlN)"
    $rels = [IO.File]::ReadAllText($relsPath, $utf8)
    if ($rels -notmatch ('Id="' + $id + '"')) {
        $new = "<Relationship Id=`"$id`" Type=`"http://schemas.openxmlformats.org/officeDocument/2006/relationships/hyperlink`" Target=`"$(Esc $url)`" TargetMode=`"External`"/>"
        $rels = $rels.Replace('</Relationships>', $new + '</Relationships>')
        [IO.File]::WriteAllText($relsPath, $rels, $noBom)
    }
    return $id
}

# One figure cell: picture, numbered caption with a bookmark, explanation.
function FigureCell([string]$fileName, [string]$caption, [string]$explain, [int]$num) {
    $img = ImageRel $fileName
    $dims = [System.Drawing.Image]::FromFile($img.src)
    $iw = $dims.Width; $ih = $dims.Height; $dims.Dispose()
    $cx = 2651760
    $cy = [int]($cx * $ih / $iw)
    $script:docId++
    $pic = "<w:p><w:pPr><w:keepNext/><w:spacing w:before=`"60`" w:after=`"40`"/><w:jc w:val=`"center`"/></w:pPr><w:r><w:drawing><wp:inline distT=`"0`" distB=`"0`" distL=`"0`" distR=`"0`"><wp:extent cx=`"$cx`" cy=`"$cy`"/><wp:docPr id=`"$($script:docId)`" name=`"Figura $num`"/><wp:cNvGraphicFramePr><a:graphicFrameLocks noChangeAspect=`"1`"/></wp:cNvGraphicFramePr><a:graphic><a:graphicData uri=`"http://schemas.openxmlformats.org/drawingml/2006/picture`"><pic:pic><pic:nvPicPr><pic:cNvPr id=`"$($script:docId)`" name=`"$fileName`"/><pic:cNvPicPr/></pic:nvPicPr><pic:blipFill><a:blip r:embed=`"$($img.id)`"/><a:stretch><a:fillRect/></a:stretch></pic:blipFill><pic:spPr><a:xfrm><a:off x=`"0`" y=`"0`"/><a:ext cx=`"$cx`" cy=`"$cy`"/></a:xfrm><a:prstGeom prst=`"rect`"><a:avLst/></a:prstGeom></pic:spPr></pic:pic></a:graphicData></a:graphic></wp:inline></w:drawing></w:r></w:p>"
    $script:bmId++
    $bm = $script:bmId
    $capXml = "<w:p><w:pPr><w:keepNext/><w:spacing w:before=`"0`" w:after=`"20`"/><w:jc w:val=`"left`"/></w:pPr><w:bookmarkStart w:id=`"$bm`" w:name=`"fig_$num`"/>" + (Run 'Figura ' $true 18 $false $null) + "<w:fldSimple w:instr=`" SEQ Figura \* ARABIC `"><w:r><w:rPr><w:b/><w:sz w:val=`"18`"/><w:szCs w:val=`"18`"/></w:rPr><w:t>$num</w:t></w:r></w:fldSimple><w:bookmarkEnd w:id=`"$bm`"/>" + (Run (': ' + $caption) $true 18 $false $null) + '</w:p>'
    $expXml = "<w:p><w:pPr><w:spacing w:before=`"0`" w:after=`"0`" w:line=`"240`" w:lineRule=`"auto`"/><w:jc w:val=`"both`"/></w:pPr>$(Run $explain $false 18 $false $null)</w:p>"
    $script:figs.Add([pscustomobject]@{ n = $num; text = "Figura ${num}: $caption"; bm = "fig_$num" })
    return $pic + $capXml + $expXml
}

# A two-column borderless grid of figures; keeps pairs together and saves space.
function Pair([string[]]$f) {
    $script:figN++
    $c1 = FigureCell $f[0] $f[1] $f[2] $script:figN
    $cell1 = "<w:tc><w:tcPr><w:tcW w:w=`"4680`" w:type=`"dxa`"/><w:vAlign w:val=`"top`"/></w:tcPr>$c1</w:tc>"
    $cell2 = '<w:tc><w:tcPr><w:tcW w:w="4680" w:type="dxa"/></w:tcPr><w:p/></w:tc>'
    if ($f.Count -ge 6 -and $f[3]) {
        $script:figN++
        $c2 = FigureCell $f[3] $f[4] $f[5] $script:figN
        $cell2 = "<w:tc><w:tcPr><w:tcW w:w=`"4680`" w:type=`"dxa`"/><w:vAlign w:val=`"top`"/></w:tcPr>$c2</w:tc>"
    }
    $none = @('top', 'left', 'bottom', 'right', 'insideH', 'insideV') | ForEach-Object { "<w:$_ w:val=`"nil`"/>" }
    $xml = '<w:tbl><w:tblPr><w:tblW w:w="9360" w:type="dxa"/><w:tblBorders>' + ($none -join '') + '</w:tblBorders><w:tblLayout w:type="fixed"/><w:tblCellMar><w:left w:w="100" w:type="dxa"/><w:right w:w="100" w:type="dxa"/></w:tblCellMar></w:tblPr><w:tblGrid><w:gridCol w:w="4680"/><w:gridCol w:w="4680"/></w:tblGrid>'
    $xml += "<w:tr><w:trPr><w:cantSplit/></w:trPr>$cell1$cell2</w:tr></w:tbl>"
    return $xml + '<w:p><w:pPr><w:spacing w:before="0" w:after="60"/></w:pPr></w:p>'
}

# Reference entry with a bookmark (target of [n] citations) and clickable URL.
function RefPara([string]$n, [string]$text) {
    $script:bmId++
    $bm = $script:bmId
    $runs = "<w:bookmarkStart w:id=`"$bm`" w:name=`"ref_$n`"/>" + (Run "[$n] " $false 20 $false $null) + "<w:bookmarkEnd w:id=`"$bm`"/>"
    foreach ($tok in [regex]::Split($text, '(https://\S+)')) {
        if ($tok -eq '') { continue }
        if ($tok -match '^https://') {
            $rid = ExternalRel $tok
            $runs += (LinkRun $tok $null $rid 20)
        }
        else { $runs += (Run $tok $false 20 $false $null) }
    }
    return "<w:p><w:pPr><w:spacing w:after=`"80`" w:line=`"252`" w:lineRule=`"auto`"/><w:ind w:left=`"454`" w:hanging=`"454`"/><w:jc w:val=`"left`"/></w:pPr>$runs</w:p>"
}

# Raw HTTP text in monospace.
function RawLines([string]$path) {
    $out = ''
    foreach ($rl in [IO.File]::ReadAllLines($path, $utf8)) {
        $out += "<w:p><w:pPr><w:spacing w:after=`"0`" w:line=`"240`" w:lineRule=`"auto`"/></w:pPr><w:r><w:rPr><w:rFonts w:ascii=`"Consolas`" w:hAnsi=`"Consolas`" w:cs=`"Consolas`"/><w:sz w:val=`"16`"/><w:szCs w:val=`"16`"/></w:rPr><w:t xml:space=`"preserve`">$(Esc $rl)</w:t></w:r></w:p>"
    }
    return $out
}

# Numbered table caption (Tabela N) with a bookmark.
function TableCaption([string]$caption) {
    $script:tabN++
    $num = $script:tabN
    $script:bmId++
    $bm = $script:bmId
    $script:tabs.Add([pscustomobject]@{ n = $num; text = "Tabela ${num}: $caption"; bm = "tab_$num" })
    return "<w:p><w:pPr><w:keepNext/><w:spacing w:before=`"120`" w:after=`"60`"/><w:jc w:val=`"left`"/></w:pPr><w:bookmarkStart w:id=`"$bm`" w:name=`"tab_$num`"/>" + (Run 'Tabela ' $true 20 $false $null) + "<w:fldSimple w:instr=`" SEQ Tabela \* ARABIC `"><w:r><w:rPr><w:b/><w:sz w:val=`"20`"/><w:szCs w:val=`"20`"/></w:rPr><w:t>$num</w:t></w:r></w:fldSimple><w:bookmarkEnd w:id=`"$bm`"/>" + (Run (': ' + $caption) $true 20 $false $null) + '</w:p>'
}

# List paragraph inside a TOC-style field; the field is refreshed by Word (Ctrl+A, F9).
function ListXml([object[]]$items, [string]$switch, [string]$heading) {
    $tabXml = '<w:tabs><w:tab w:val="right" w:leader="dot" w:pos="9350"/></w:tabs>'
    $out = "<w:p><w:pPr><w:keepNext/><w:spacing w:before=`"240`" w:after=`"120`"/></w:pPr>" + (Run $heading $true 28 $false $null) + '</w:p>'
    for ($i = 0; $i -lt $items.Count; $i++) {
        $it = $items[$i]
        $begin = ''
        $endMark = ''
        if ($i -eq 0) { $begin = "<w:r><w:fldChar w:fldCharType=`"begin`"/></w:r><w:r><w:instrText xml:space=`"preserve`"> TOC \h \z \c `"$switch`" </w:instrText></w:r><w:r><w:fldChar w:fldCharType=`"separate`"/></w:r>" }
        if ($i -eq $items.Count - 1) { $endMark = '<w:r><w:fldChar w:fldCharType="end"/></w:r>' }
        $link = "<w:hyperlink w:anchor=`"$($it.bm)`" w:history=`"1`">" + (Run $it.text $false 20 $false $null) + '</w:hyperlink>'
        $out += "<w:p><w:pPr>$tabXml<w:spacing w:after=`"60`"/></w:pPr>$begin$link$endMark</w:p>"
    }
    return $out
}

# ---- main pass over the content ----
$body = New-Object System.Text.StringBuilder
$lines = $content -split "`r?`n"
$i = 0
while ($i -lt $lines.Count) {
    $l = $lines[$i]
    if ($l.Trim() -eq '') { $i++; continue }
    if ($l.StartsWith('H1|')) { [void]$body.Append((Para 'Heading1' $l.Substring(3) $null $false 0 $false)); $i++; continue }
    if ($l.StartsWith('H2|')) { [void]$body.Append((Para 'Heading2' $l.Substring(3) $null $false 0 $false)); $i++; continue }
    if ($l.StartsWith('CAP|')) { [void]$body.Append((TableCaption $l.Substring(4))); $i++; continue }
    if ($l.StartsWith('P|')) { [void]$body.Append((Para $null $l.Substring(2) 'both' $false 0 $false)); $i++; continue }
    if ($l.StartsWith('PAIR|')) { [void]$body.Append((Pair ($l.Split('|') | Select-Object -Skip 1))); $i++; continue }
    if ($l.StartsWith('REF|')) {
        $sep = $l.IndexOf('|', 4)
        [void]$body.Append((RefPara $l.Substring(4, $sep - 4) $l.Substring($sep + 1)))
        $i++; continue
    }
    if ($l.StartsWith('RAW|')) { [void]$body.Append((RawLines ([IO.Path]::Combine($work, $l.Substring(4))))); $i++; continue }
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

# ---- lists at the start of the body, then a page break before Abstrakti ----
$lists = ListXml $script:figs.ToArray() 'Figura' 'Lista e figurave'
$lists += ListXml $script:tabs.ToArray() 'Tabela' 'Lista e tabelave'
$lists += '<w:p><w:r><w:br w:type="page"/></w:r></w:p>'

[IO.File]::WriteAllText($docPath, $prefix + $lists + $body.ToString() + $suffix, $noBom)
[IO.File]::WriteAllText($relsPath, [IO.File]::ReadAllText($relsPath, $utf8), $noBom)

# Validate the XML before packing.
[xml]$check = [IO.File]::ReadAllText($docPath, $utf8)
[xml]$checkRels = [IO.File]::ReadAllText($relsPath, $utf8)
[xml]$checkCt = [IO.File]::ReadAllText($ctPath, $utf8)
Write-Output ("Body rebuilt: figures={0}, tables={1}, refs={2}, urls={3}" -f $script:figs.Count, $script:tabs.Count, 7, $script:urlN)

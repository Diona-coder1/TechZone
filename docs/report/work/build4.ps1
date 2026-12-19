$ErrorActionPreference = 'Stop'
Add-Type -AssemblyName System.Drawing
$work = Split-Path -Parent $MyInvocation.MyCommand.Path
$tpl = Join-Path $work 'tpl'
$utf8 = [Text.Encoding]::UTF8
$noBom = New-Object System.Text.UTF8Encoding($false)

$content = [IO.File]::ReadAllText([IO.Path]::Combine($work, 'content3.txt'), $utf8)
$docPath = [IO.Path]::Combine($tpl, 'word', 'document.xml')
$relsPath = [IO.Path]::Combine($tpl, 'word', '_rels', 'document.xml.rels')
$ctPath = [IO.Path]::Combine($tpl, '[Content_Types].xml')
$doc = [IO.File]::ReadAllText($docPath, $utf8)

# ---- 1. Cover: everything before the contents heading (old contents and lists are dropped) ----
$cPos = $doc.IndexOf('>Përmbajtja<')
if ($cPos -lt 0) { throw 'Contents heading not found; cover cannot be separated' }
$cStart = [Math]::Max($doc.LastIndexOf('<w:p>', $cPos), $doc.LastIndexOf('<w:p ', $cPos))
$cover = $doc.Substring(0, $cStart)

# Body starts at the first Heading 1 in the original document; the sectPr is kept.
$sect = $doc.LastIndexOf('<w:sectPr')
$suffix = $doc.Substring($sect)

# Cover: no hyperlinks anywhere (names and emails stay plain text).
$cover = [regex]::Replace($cover, '<w:hyperlink\b[^>]*>(.*?)</w:hyperlink>', '$1', 'Singleline')

# Cover: students sorted alphabetically by surname, numbered 1-4 again.
# Student names and university emails come from a local, git-ignored file (see students.example.json).
$studentsFile = [IO.Path]::Combine($work, 'students.local.json')
if (-not (Test-Path $studentsFile)) { throw "Missing $studentsFile; copy students.example.json and fill in the official addresses." }
$students = @([IO.File]::ReadAllText($studentsFile, $utf8) | ConvertFrom-Json | ForEach-Object { @{ surname = $_.surname; name = $_.name; email = $_.email } })
$sorted = $students | Sort-Object { $_.surname }
$slots = New-Object System.Collections.Generic.List[object]
foreach ($row in [regex]::Matches($cover, '<w:tr[ >].*?</w:tr>', 'Singleline')) {
    $cells = [regex]::Matches($row.Value, '<w:tc>.*?</w:tc>', 'Singleline')
    for ($k = 0; $k -lt $cells.Count; $k++) {
        if ($cells[$k].Value -match 'student\.uni-pr\.edu' -and $k -gt 0) {
            $slots.Add([pscustomobject]@{ rowXml = $row.Value; nameCell = $cells[$k - 1].Value; emailCell = $cells[$k].Value; rowStart = $row.Index })
        }
    }
}
if ($slots.Count -ne 4) { throw "Expected 4 student slots, found $($slots.Count)" }

function Set-CellText([string]$cellXml, [string]$text) {
    $first = $true
    return [regex]::Replace($cellXml, '<w:t(\s[^>]*)?>[^<]*</w:t>', {
        param($mm)
        $script:tmp = $script:tmp
        if ($script:firstT) { $script:firstT = $false; return "<w:t xml:space=`"preserve`">$([Security.SecurityElement]::Escape($script:newText))</w:t>" }
        return '<w:t xml:space="preserve"></w:t>'
    })
}

# Replace each slot's name and email cells in document order (rows are processed top to bottom).
$coverNew = $cover
for ($s = 0; $s -lt 4; $s++) {
    $slot = $slots[$s]
    $st = $sorted[$s]
    $script:firstT = $true; $script:newText = "$($s + 1). $($st.name)"
    $newName = [regex]::Replace($slot.nameCell, '<w:t(\s[^>]*)?>[^<]*</w:t>', { param($mm) if ($script:firstT) { $script:firstT = $false; "<w:t xml:space=`"preserve`">$($script:newText)</w:t>" } else { '<w:t xml:space="preserve"></w:t>' } })
    $script:firstT = $true; $script:newText = $st.email
    $newEmail = [regex]::Replace($slot.emailCell, '<w:t(\s[^>]*)?>[^<]*</w:t>', { param($mm) if ($script:firstT) { $script:firstT = $false; "<w:t xml:space=`"preserve`">$($script:newText)</w:t>" } else { '<w:t xml:space="preserve"></w:t>' } })
    $idxName = $coverNew.IndexOf($slot.nameCell)
    if ($idxName -lt 0) { throw "name cell $s not found" }
    $coverNew = $coverNew.Substring(0, $idxName) + $newName + $coverNew.Substring($idxName + $slot.nameCell.Length)
    $idxEmail = $coverNew.IndexOf($slot.emailCell)
    if ($idxEmail -lt 0) { throw "email cell $s not found" }
    $coverNew = $coverNew.Substring(0, $idxEmail) + $newEmail + $coverNew.Substring($idxEmail + $slot.emailCell.Length)
}
$cover = $coverNew

# Cover: the empty paragraphs between the title and the city line are reduced to two, so
# that "Prishtinë, 2026" stays on the first page. Paragraphs inside tables are left alone.
$tblSpans = [regex]::Matches($cover, '<w:tbl>.*?</w:tbl>', 'Singleline') | ForEach-Object { @{ s = $_.Index; e = $_.Index + $_.Length } }
$tPos = $cover.IndexOf('Titulli')
$cityPos = $cover.IndexOf('Prishtinë, 2026')
if ($tPos -gt 0 -and $cityPos -gt $tPos) {
    $kept = 0
    $emptyMatches = [regex]::Matches($cover.Substring($tPos, $cityPos - $tPos), '<w:p[ >](?:(?!</w:p>).)*</w:p>', 'Singleline')
    $removals = New-Object System.Collections.Generic.List[object]
    foreach ($pm in $emptyMatches) {
        $abs = $tPos + $pm.Index
        $inTable = $false
        foreach ($sp in $tblSpans) { if ($abs -ge $sp.s -and $abs -lt $sp.e) { $inTable = $true } }
        $hasText = [regex]::IsMatch($pm.Value, '<w:t[ >][^<]*\S')
        $hasSpecial = [regex]::IsMatch($pm.Value, '<w:(drawing|br|pict)')
        if (-not $inTable -and -not $hasText -and -not $hasSpecial) {
            $kept++
            if ($kept -gt 2) { $removals.Add(@{ s = $abs; l = $pm.Length }) }
        }
    }
    for ($r = $removals.Count - 1; $r -ge 0; $r--) {
        $cover = $cover.Remove($removals[$r].s, $removals[$r].l)
    }
}

# Page break after the cover.
$cover += '<w:p><w:r><w:br w:type="page"/></w:r></w:p>'

$script:bmId = 100
$script:docId = 2000
$script:figN = 0
$script:tabN = 0
$script:secN = 0
$script:figs = New-Object System.Collections.Generic.List[object]
$script:tabs = New-Object System.Collections.Generic.List[object]
$script:heads = New-Object System.Collections.Generic.List[object]
$script:urlN = 0
$script:pending = New-Object System.Collections.Generic.List[object]

# Content types: jpg must be declared for the Burp screenshots.
$ct = [IO.File]::ReadAllText($ctPath, $utf8)
if ($ct -notmatch 'Extension="jpg"') {
    $ct = $ct.Replace('<Default ContentType="image/png" Extension="png"/>', '<Default ContentType="image/png" Extension="png"/><Default ContentType="image/jpeg" Extension="jpg"/>')
    [IO.File]::WriteAllText($ctPath, $ct, $noBom)
}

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

function NewBm { $script:bmId++; return $script:bmId }

# Body paragraph with clickable citations such as [3].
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

# Heading with a bookmark so the contents can link to it.
function HeadPara([string]$style, [string]$text) {
    $bm = NewBm
    $name = "sec_$bm"
    $script:heads.Add([pscustomobject]@{ level = [int]($style.Substring(7)); text = $text; bm = $name })
    return "<w:p><w:pPr><w:pStyle w:val=`"$style`"/></w:pPr><w:bookmarkStart w:id=`"$bm`" w:name=`"$name`"/>$(Run $text $false 0 $false $null)<w:bookmarkEnd w:id=`"$bm`"/></w:p>"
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
    Copy-Item $src $dest -Force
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

# One figure cell. All figures share the same frame (16:10): the picture is cropped, not stretched.
function FigureCell([string]$fileName, [string]$caption, [string]$explain, [int]$num) {
    $img = ImageRel $fileName
    $dims = [System.Drawing.Image]::FromFile($img.src)
    $iw = $dims.Width; $ih = $dims.Height; $dims.Dispose()
    $frame = 1.6
    $cx = 2880360
    $cy = [int]($cx / $frame)
    $aspect = $iw / $ih
    $l = 0; $r = 0; $t = 0; $b = 0
    if ($aspect -gt $frame) { $keep = $frame / $aspect; $l = [int]((1 - $keep) / 2 * 100000); $r = $l }
    elseif ($aspect -lt $frame) { $keep = $aspect / $frame; $t = [int]((1 - $keep) / 2 * 100000); $b = $t }
    $crop = "<a:srcRect l=`"$l`" t=`"$t`" r=`"$r`" b=`"$b`"/>"
    $script:docId++
    $pic = "<w:p><w:pPr><w:keepNext/><w:spacing w:before=`"60`" w:after=`"40`"/><w:jc w:val=`"center`"/></w:pPr><w:r><w:drawing><wp:inline distT=`"0`" distB=`"0`" distL=`"0`" distR=`"0`"><wp:extent cx=`"$cx`" cy=`"$cy`"/><wp:docPr id=`"$($script:docId)`" name=`"Figura $num`"/><wp:cNvGraphicFramePr><a:graphicFrameLocks noChangeAspect=`"1`"/></wp:cNvGraphicFramePr><a:graphic><a:graphicData uri=`"http://schemas.openxmlformats.org/drawingml/2006/picture`"><pic:pic><pic:nvPicPr><pic:cNvPr id=`"$($script:docId)`" name=`"$fileName`"/><pic:cNvPicPr/></pic:nvPicPr><pic:blipFill><a:blip r:embed=`"$($img.id)`"/>$crop<a:stretch><a:fillRect/></a:stretch></pic:blipFill><pic:spPr><a:xfrm><a:off x=`"0`" y=`"0`"/><a:ext cx=`"$cx`" cy=`"$cy`"/></a:xfrm><a:prstGeom prst=`"rect`"><a:avLst/></a:prstGeom></pic:spPr></pic:pic></a:graphicData></a:graphic></wp:inline></w:drawing></w:r></w:p>"
    $bm = NewBm
    $capXml = "<w:p><w:pPr><w:keepNext/><w:spacing w:before=`"0`" w:after=`"20`"/><w:jc w:val=`"left`"/></w:pPr><w:bookmarkStart w:id=`"$bm`" w:name=`"fig_$num`"/>" + (Run 'Figura ' $true 18 $false $null) + "<w:fldSimple w:instr=`" SEQ Figura \* ARABIC `"><w:r><w:rPr><w:b/><w:sz w:val=`"18`"/><w:szCs w:val=`"18`"/></w:rPr><w:t>$num</w:t></w:r></w:fldSimple><w:bookmarkEnd w:id=`"$bm`"/>" + (Run (': ' + $caption) $true 18 $false $null) + '</w:p>'
    $expXml = "<w:p><w:pPr><w:spacing w:before=`"0`" w:after=`"0`" w:line=`"240`" w:lineRule=`"auto`"/><w:jc w:val=`"both`"/></w:pPr>$(Run $explain $false 18 $false $null)</w:p>"
    $script:figs.Add([pscustomobject]@{ n = $num; text = "Figura ${num}: $caption"; bm = "fig_$num" })
    return $pic + $capXml + $expXml
}

# Figures are placed four to a page: a 2 x 2 borderless grid, each group on its own page.
function FigureGroup([object[]]$items) {
    $none = @('top', 'left', 'bottom', 'right', 'insideH', 'insideV') | ForEach-Object { "<w:$_ w:val=`"nil`"/>" }
    $xml = '<w:p><w:r><w:br w:type="page"/></w:r></w:p>'
    $xml += '<w:tbl><w:tblPr><w:tblW w:w="9360" w:type="dxa"/><w:tblBorders>' + ($none -join '') + '</w:tblBorders><w:tblLayout w:type="fixed"/><w:tblCellMar><w:left w:w="40" w:type="dxa"/><w:right w:w="40" w:type="dxa"/></w:tblCellMar></w:tblPr><w:tblGrid><w:gridCol w:w="4680"/><w:gridCol w:w="4680"/></w:tblGrid>'
    for ($row = 0; $row -lt 2; $row++) {
        $xml += '<w:tr><w:trPr><w:cantSplit/></w:trPr>'
        for ($col = 0; $col -lt 2; $col++) {
            $k = $row * 2 + $col
            $cellBody = '<w:p/>'
            if ($k -lt $items.Count) {
                $script:figN++
                $cellBody = FigureCell $items[$k].file $items[$k].cap $items[$k].exp $script:figN
            }
            $xml += "<w:tc><w:tcPr><w:tcW w:w=`"4680`" w:type=`"dxa`"/><w:vAlign w:val=`"top`"/></w:tcPr>$cellBody</w:tc>"
        }
        $xml += '</w:tr>'
    }
    $xml += '</w:tbl>'
    return $xml + '<w:p><w:pPr><w:spacing w:before="0" w:after="0"/></w:pPr></w:p>'
}

function FlushFigures() {
    if ($script:pending.Count -eq 0) { return '' }
    $out = ''
    $items = $script:pending.ToArray()
    $script:pending.Clear()
    for ($g = 0; $g -lt $items.Count; $g += 4) {
        $end = [Math]::Min($g + 3, $items.Count - 1)
        $out += FigureGroup $items[$g..$end]
    }
    return $out
}

function RefPara([string]$n, [string]$text) {
    $bm = NewBm
    $runs = "<w:bookmarkStart w:id=`"$bm`" w:name=`"ref_$n`"/>" + (Run "[$n] " $false 20 $false $null) + "<w:bookmarkEnd w:id=`"$bm`"/>"
    foreach ($tok in [regex]::Split($text, '(https://\S+)')) {
        if ($tok -eq '') { continue }
        if ($tok -match '^https://') { $rid = ExternalRel $tok; $runs += (LinkRun $tok $null $rid 20) }
        else { $runs += (Run $tok $false 20 $false $null) }
    }
    return "<w:p><w:pPr><w:spacing w:after=`"80`" w:line=`"252`" w:lineRule=`"auto`"/><w:ind w:left=`"454`" w:hanging=`"454`"/><w:jc w:val=`"left`"/></w:pPr>$runs</w:p>"
}

function RawLines([string]$path) {
    $out = ''
    foreach ($rl in [IO.File]::ReadAllLines($path, $utf8)) {
        $out += "<w:p><w:pPr><w:spacing w:after=`"0`" w:line=`"240`" w:lineRule=`"auto`"/></w:pPr><w:r><w:rPr><w:rFonts w:ascii=`"Consolas`" w:hAnsi=`"Consolas`" w:cs=`"Consolas`"/><w:sz w:val=`"16`"/><w:szCs w:val=`"16`"/></w:rPr><w:t xml:space=`"preserve`">$(Esc $rl)</w:t></w:r></w:p>"
    }
    return $out
}

function TableCaption([string]$caption) {
    $script:tabN++
    $num = $script:tabN
    $bm = NewBm
    $script:tabs.Add([pscustomobject]@{ n = $num; text = "Tabela ${num}: $caption"; bm = "tab_$num" })
    return "<w:p><w:pPr><w:keepNext/><w:spacing w:before=`"120`" w:after=`"60`"/><w:jc w:val=`"left`"/></w:pPr><w:bookmarkStart w:id=`"$bm`" w:name=`"tab_$num`"/>" + (Run 'Tabela ' $true 20 $false $null) + "<w:fldSimple w:instr=`" SEQ Tabela \* ARABIC `"><w:r><w:rPr><w:b/><w:sz w:val=`"20`"/><w:szCs w:val=`"20`"/></w:rPr><w:t>$num</w:t></w:r></w:fldSimple><w:bookmarkEnd w:id=`"$bm`"/>" + (Run (': ' + $caption) $true 20 $false $null) + '</w:p>'
}

# A contents field with cached, clickable entries. Word refreshes page numbers on Ctrl+A, F9.
function FieldList([object[]]$items, [string]$instr, [string]$heading, [bool]$indentLevel) {
    $tabXml = '<w:tabs><w:tab w:val="right" w:leader="dot" w:pos="9350"/></w:tabs>'
    $out = "<w:p><w:pPr><w:keepNext/><w:spacing w:before=`"120`" w:after=`"160`"/></w:pPr>" + (Run $heading $true 28 $false $null) + '</w:p>'
    if ($items.Count -eq 0) { return $out }
    for ($i = 0; $i -lt $items.Count; $i++) {
        $it = $items[$i]
        $begin = ''
        $endMark = ''
        if ($i -eq 0) { $begin = "<w:r><w:fldChar w:fldCharType=`"begin`"/></w:r><w:r><w:instrText xml:space=`"preserve`"> $instr </w:instrText></w:r><w:r><w:fldChar w:fldCharType=`"separate`"/></w:r>" }
        if ($i -eq $items.Count - 1) { $endMark = '<w:r><w:fldChar w:fldCharType="end"/></w:r>' }
        $ind = if ($indentLevel -and $it.level -eq 2) { '<w:ind w:left="454"/>' } else { '' }
        $bold = $indentLevel -and $it.level -eq 1
        $link = "<w:hyperlink w:anchor=`"$($it.bm)`" w:history=`"1`">" + (Run $it.text $bold 20 $false $null) + '</w:hyperlink>'
        $out += "<w:p><w:pPr>$tabXml<w:spacing w:before=`"$(if ($bold) { 120 } else { 0 })`" w:after=`"60`"/>$ind</w:pPr>$begin$link$endMark</w:p>"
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
    if ($l.StartsWith('PAIR|')) {
        $f = $l.Split('|')
        $j = 1
        while ($j + 2 -lt $f.Count -and $f[$j]) {
            $script:pending.Add([pscustomobject]@{ file = $f[$j]; cap = $f[$j + 1]; exp = $f[$j + 2] })
            $j += 3
        }
        $i++; continue
    }
    [void]$body.Append((FlushFigures))
    if ($l.StartsWith('H1|')) { [void]$body.Append((HeadPara 'Heading1' $l.Substring(3))); $i++; continue }
    if ($l.StartsWith('H2|')) { [void]$body.Append((HeadPara 'Heading2' $l.Substring(3))); $i++; continue }
    if ($l.StartsWith('CAP|')) { [void]$body.Append((TableCaption $l.Substring(4))); $i++; continue }
    if ($l.StartsWith('P|')) { [void]$body.Append((Para $null $l.Substring(2) 'both' $false 0 $false)); $i++; continue }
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
[void]$body.Append((FlushFigures))

# ---- front matter: contents (clickable), list of figures, list of tables ----
$front = ''
$front += FieldList ($script:heads.ToArray() | Where-Object { $_.level -le 2 }) 'TOC \o "1-2" \h \z \u' 'Përmbajtja' $true
$front += '<w:p><w:r><w:br w:type="page"/></w:r></w:p>'
$front += FieldList $script:figs.ToArray() 'TOC \h \z \c "Figura"' 'Lista e figurave' $false
$front += FieldList $script:tabs.ToArray() 'TOC \h \z \c "Tabela"' 'Lista e tabelave' $false
$front += '<w:p><w:r><w:br w:type="page"/></w:r></w:p>'

# Mark the rebuilt heading list for Word (it is regenerated on Ctrl+A, F9).
[IO.File]::WriteAllText($docPath, $cover + $front + $body.ToString() + $suffix, $noBom)

[xml]$check = [IO.File]::ReadAllText($docPath, $utf8)
[xml]$checkRels = [IO.File]::ReadAllText($relsPath, $utf8)
[xml]$checkCt = [IO.File]::ReadAllText($ctPath, $utf8)
Write-Output ("Built: figures={0}, tables={1}, headings={2}, urls={3}" -f $script:figs.Count, $script:tabs.Count, $script:heads.Count, $script:urlN)

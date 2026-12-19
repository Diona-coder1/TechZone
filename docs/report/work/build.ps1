﻿$ErrorActionPreference = 'Stop'
$work = Split-Path -Parent $MyInvocation.MyCommand.Path
$tpl = Join-Path $work 'tpl'
$utf8 = [Text.Encoding]::UTF8
$noBom = New-Object System.Text.UTF8Encoding($false)

$content = [IO.File]::ReadAllText((Join-Path $work 'content.txt'), $utf8)
$docPath = Join-Path $tpl 'word\document.xml'
$doc = [IO.File]::ReadAllText($docPath, $utf8)

# Body starts at the paragraph that holds the first Heading 1 (Abstrakti); the cover and TOC are kept.
$h1 = $doc.IndexOf('<w:pStyle w:val="Heading1"/>')
if ($h1 -lt 0) { throw 'Heading1 not found in template' }
$bodyStart = [Math]::Max($doc.LastIndexOf('<w:p ', $h1), $doc.LastIndexOf('<w:p>', $h1))
$sect = $doc.LastIndexOf('<w:sectPr')
$prefix = $doc.Substring(0, $bodyStart)
$suffix = $doc.Substring($sect)

# Cover placeholders (template text is kept otherwise).
$prefix = $prefix.Replace('Titulli i projektit: Këtu duhet te shënohet titulli i punimit', 'Titulli i projektit: Testimi i sigurisë së aplikacionit TechZone me Burp Suite')
$prefix = $prefix.Replace('Emri &amp; mbiemri studentëve / email adresa', 'Studentët / email adresa')
# Student names and university emails come from a local, git-ignored file (see students.example.json).
$studentsFile = Join-Path $work 'students.local.json'
if (-not (Test-Path $studentsFile)) { throw "Missing $studentsFile; copy students.example.json and fill in the official addresses." }
$students = [IO.File]::ReadAllText($studentsFile, $utf8) | ConvertFrom-Json
$prefix = $prefix.Replace('1. Filan Fisteku', "1. $($students[0].name)")
$prefix = $prefix.Replace('filan.fisteku@student.uni-pr.edu', $students[0].email)
for ($i = 1; $i -lt 4; $i++) {
    $prefix = $prefix.Replace("<w:t xml:space=`"preserve`">$($i + 1).</w:t>", "<w:t xml:space=`"preserve`">$($i + 1). $($students[$i].name) ($($students[$i].email))</w:t>")
}

function Esc([string]$s) { return $s.Replace('&', '&amp;').Replace('<', '&lt;').Replace('>', '&gt;') }

function Para([string]$style, [string]$text, [string]$jc, [bool]$bold, [int]$size, [bool]$keepNext) {
    $ppr = ''
    if ($style) { $ppr += "<w:pStyle w:val=`"$style`"/>" }
    if ($keepNext) { $ppr += '<w:keepNext/>' }
    if (-not $style) { $ppr += '<w:spacing w:after="120" w:line="276" w:lineRule="auto"/>' }
    if ($jc) { $ppr += "<w:jc w:val=`"$jc`"/>" }
    $rpr = ''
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
            $xml += (Para $null $cell 'left' $isHeader 18 $false).Replace('<w:spacing w:after="120" w:line="276" w:lineRule="auto"/>', '<w:spacing w:before="20" w:after="20"/>')
            $xml += '</w:tc>'
        }
        $xml += '</w:tr>'
    }
    $xml += '</w:tbl>'
    return $xml + '<w:p><w:pPr><w:spacing w:after="60"/></w:pPr></w:p>'
}

$body = New-Object System.Text.StringBuilder
$lines = $content -split "`r?`n"
$i = 0
while ($i -lt $lines.Count) {
    $l = $lines[$i]
    if ($l.Trim() -eq '') { $i++; continue }
    if ($l.StartsWith('H1|')) { [void]$body.Append((Para 'Heading1' $l.Substring(3) $null $false 0 $false)); $i++; continue }
    if ($l.StartsWith('H2|')) { [void]$body.Append((Para 'Heading2' $l.Substring(3) $null $false 0 $false)); $i++; continue }
    if ($l.StartsWith('CAP|')) { [void]$body.Append((Para $null $l.Substring(4) 'left' $true 20 $true)); $i++; continue }
    if ($l.StartsWith('P|')) { [void]$body.Append((Para $null $l.Substring(2) 'both' $false 0 $false)); $i++; continue }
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

$newDoc = $prefix + $body.ToString() + $suffix
[IO.File]::WriteAllText($docPath, $newDoc, $noBom)

# Header: project name placeholder.
$hdrPath = Join-Path $tpl 'word\header1.xml'
$hdr = [IO.File]::ReadAllText($hdrPath, $utf8)
$hdr = $hdr.Replace('Emri i projektit', 'TechZone – Testimi i sigurisë me Burp Suite')
[IO.File]::WriteAllText($hdrPath, $hdr, $noBom)

# Validate XML before packing.
[xml]$check = [IO.File]::ReadAllText($docPath, $utf8)
[xml]$checkHdr = [IO.File]::ReadAllText($hdrPath, $utf8)

Add-Type -AssemblyName System.IO.Compression.FileSystem
$out = Join-Path $work '..\TechZone-Raporti-AL.docx'
if (Test-Path $out) { Remove-Item $out -Force }
[IO.Compression.ZipFile]::CreateFromDirectory($tpl, $out)
Write-Output "Built: $((Resolve-Path $out).Path) paragraphs=$($body.ToString().Split('<w:p>').Count - 1)"

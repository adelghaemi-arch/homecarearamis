$ErrorActionPreference = 'Stop'

try {
    $siteInput = Read-Host 'Site base URL (must start with https://)'
    $siteUri = [System.Uri]::new($siteInput.Trim())
    if ($siteUri.Scheme -ne 'https' -or $siteUri.UserInfo -or $siteUri.Query -or $siteUri.Fragment) {
        throw 'Enter only the HTTPS site base URL. Do not put an API key or query string in the URL.'
    }
    $site = $siteUri.GetLeftPart([System.UriPartial]::Path).TrimEnd('/')
    $secureKey = Read-Host 'API key (input stays masked)' -AsSecureString
    $keyPointer = [IntPtr]::Zero
    $apiKey = $null
    $headers = $null

    try {
        $keyPointer = [Runtime.InteropServices.Marshal]::SecureStringToBSTR($secureKey)
        $apiKey = [Runtime.InteropServices.Marshal]::PtrToStringBSTR($keyPointer)
        $headers = @{ 'X-Aramis-Api-Key' = $apiKey }
        $articles = New-Object 'System.Collections.Generic.List[object]'
        $firstPage = $null
        $page = 1
        $totalPages = 1
        $pageSize = 100

        do {
            $requestUrl = '{0}/wp-json/aramis/v1/taxonomy/inventory?page={1}&per_page={2}' -f $site, $page, $pageSize
            $data = Invoke-RestMethod -Uri $requestUrl -Method Get -Headers $headers -TimeoutSec 120 -UseBasicParsing
            if ($data.format -ne 'aramis-taxonomy-inventory') {
                throw 'The server response is not a taxonomy inventory. Install the Aramis theme version that provides this endpoint.'
            }
            if ($null -eq $firstPage) {
                $firstPage = $data
                $totalPages = [Math]::Max(1, [int]$data.total_pages)
            }
            foreach ($article in @($data.articles)) {
                if ($null -ne $article) { $articles.Add($article) }
            }
            Write-Host ('Read page {0} of {1} ({2} articles so far).' -f $page, $totalPages, $articles.Count)
            $page++
        } while ($page -le $totalPages)

        $inventory = [ordered]@{
            format = $firstPage.format
            version = [int]$firstPage.version
            exported_at = $firstPage.exported_at
            terms = @($firstPage.terms)
            articles = @($articles.ToArray())
            article_count = [int]$firstPage.article_count
            page = 1
            per_page = $pageSize
            total_pages = $totalPages
            pages_collected = $totalPages
            note = $firstPage.note
        }

        $desktop = [Environment]::GetFolderPath('Desktop')
        if ([string]::IsNullOrWhiteSpace($desktop) -or -not (Test-Path $desktop)) {
            $desktop = (Get-Location).Path
        }
        $outputFolder = Join-Path $desktop ('Aramis-Taxonomy-Inventory-' + (Get-Date -Format 'yyyyMMdd-HHmmss'))
        New-Item -ItemType Directory -Path $outputFolder -Force | Out-Null
        $outputFile = Join-Path $outputFolder 'taxonomy-inventory.json'
        $json = ConvertTo-Json -InputObject $inventory -Depth 100
        $encoding = [System.Text.UTF8Encoding]::new($false)
        [System.IO.File]::WriteAllText($outputFile, $json, $encoding)

        Write-Host ''
        $termCount = @($inventory.terms).Count
        Write-Host ('Inventory saved to: {0}' -f $outputFile) -ForegroundColor Green
        Write-Host ('Terms: {0}; articles/pages: {1}' -f $termCount, $articles.Count)
        Write-Host 'The JSON contains no article body and no API key. Attach this JSON file here; never send the key.'
    }
    finally {
        if ($keyPointer -ne [IntPtr]::Zero) {
            [Runtime.InteropServices.Marshal]::ZeroFreeBSTR($keyPointer)
        }
        $apiKey = $null
        $headers = $null
        $secureKey = $null
    }
}
catch {
    Write-Host ''
    Write-Host 'Inventory export failed. Check HTTPS URL, API status/key, and theme version.' -ForegroundColor Red
    Write-Host $_.Exception.Message -ForegroundColor Red
    exit 1
}

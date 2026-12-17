[CmdletBinding(DefaultParameterSetName='Backup')]
param(
    [Parameter(Mandatory,ParameterSetName='Backup')][string]$BackupDirectory,
    [Parameter(Mandatory,ParameterSetName='Restore')][string]$RestoreFile,
    [string]$MySqlBin='C:\wamp64\bin\mysql\mysql8.4.7\bin'
)
$ErrorActionPreference='Stop'
$database='do_an_4_new'
$connection=@('--host=127.0.0.1','--port=3306','--user=root')
$mysql=Join-Path $MySqlBin 'mysql.exe'
if ($PSCmdlet.ParameterSetName -eq 'Backup') {
    $dir=[IO.Path]::GetFullPath($BackupDirectory)
    if ($dir -match '(?i)^C:\\wamp64\\www(?:\\|$)') { throw 'Chọn thư mục riêng ngoài web root.' }
    New-Item -ItemType Directory -Force -Path $dir | Out-Null
    $name="$database-"+[guid]::NewGuid().ToString('N')+'.sql'
    $tmp=Join-Path $dir ($name+'.partial')
    & (Join-Path $MySqlBin 'mysqldump.exe') @connection --single-transaction --no-tablespaces --skip-add-drop-table "--result-file=$tmp" $database
    if ($LASTEXITCODE -or !(Select-String -Quiet -LiteralPath $tmp -Pattern '^-- Dump completed')) {throw 'Sao lưu chưa hoàn thành.'}
    $final=Join-Path $dir $name
    Move-Item -LiteralPath $tmp -Destination $final
    (Get-FileHash -LiteralPath $final).Hash | Set-Content -LiteralPath "$final.sha256" -Encoding ascii
    Get-Item -LiteralPath $final
    return
}
$source=(Resolve-Path -LiteralPath $RestoreFile).Path
if ((Get-Content -LiteralPath "$source.sha256" -Raw).Trim() -ne (Get-FileHash -LiteralPath $source).Hash) {throw 'Mã SHA-256 không khớp.'}
$target=$database+'_restore_'+[guid]::NewGuid().ToString('N').Substring(0,10)
& $mysql @connection --execute="CREATE DATABASE $target CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci"
if ($LASTEXITCODE) {throw 'Không tạo được database phục hồi.'}
$start=[Diagnostics.ProcessStartInfo]::new()
$start.FileName=$mysql; $start.UseShellExecute=$false; $start.RedirectStandardInput=$true
foreach($argument in ($connection+@('--binary-mode','--batch',$target))) { $start.ArgumentList.Add($argument) }
$process=[Diagnostics.Process]::Start($start)
$stream=[IO.File]::OpenRead($source)
try { $stream.CopyTo($process.StandardInput.BaseStream) }
finally { $stream.Dispose(); $process.StandardInput.Close() }
$process.WaitForExit()
if ($process.ExitCode) { throw "Lỗi phục hồi vào $target" }
Write-Output $target

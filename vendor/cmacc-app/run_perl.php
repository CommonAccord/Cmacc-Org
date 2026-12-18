<?php
# Run one of the Perl parsers with a cap on memory and time, so that a single
# runaway document cannot take the whole server down. Over the cap, the parser
# is stopped and the view shows "Nothing to Show".
#   CMACC_PERL_MAX_KB       address-space limit in KB (default 384 MB)
#   CMACC_PERL_MAX_SECONDS  time limit in seconds     (default 30)
function run_perl($script, ...$args) {
    $kb      = (int) (getenv('CMACC_PERL_MAX_KB') ?: 393216);
    $seconds = (int) (getenv('CMACC_PERL_MAX_SECONDS') ?: 30);
    $cmd = "ulimit -v $kb; exec timeout -k 2 $seconds perl " . escapeshellarg(LIB_PATH . '/' . $script);
    foreach ($args as $a) { $cmd .= ' ' . escapeshellarg((string) $a); }
    return shell_exec($cmd);
}

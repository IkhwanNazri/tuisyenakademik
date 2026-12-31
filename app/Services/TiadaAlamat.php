<?php

namespace App\Services;

use RuntimeException;

/** Ibu bapa ini tiada email atau nombor telefon yang sah. Bukan masalah server. */
class TiadaAlamat extends RuntimeException {}

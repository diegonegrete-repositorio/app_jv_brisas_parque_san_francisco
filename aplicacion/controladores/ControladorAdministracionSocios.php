<?php
/**
 * Administración de socios (uso exclusivo de la directiva):
 * listar, buscar, filtrar, ver ficha, ingresar, editar, eliminar,
 * reactivar, generar clave temporal, importar y exportar a Excel.
 */
class ControladorAdministracionSocios
{
    /** Filtros disponibles en el listado: valor => texto del botón. */
    public const FILTROS = ['todos' => 'Todos', 'al_dia' => 'Al día', 'con_deuda' => 'Con deuda'];

    public function mostrar(): void
    {
        [$buscar, $filtro] = $this->filtros();
        $pagina = max(1, (int) ($_GET['pagina'] ?? 1));

        Vista::mostrar('administracion/socios/listado', [
            'titulo'          => 'Socios',
            'resultado'       => Socio::listar($buscar, $pagina, 25, $filtro),
            'buscar'          => $buscar,
            'filtro'          => $filtro,
            'pagina'          => $pagina,
            'totalEliminados' => count(Socio::listarEliminados()),
        ]);
    }

    /** Ficha del socio: datos, cuotas pendientes, cuotas pagadas y pagos. */
    public function ver(int $id): void
    {
        $socio = Socio::buscarIncluyendoEliminados($id);
        if (!$socio) {
            mensaje('error', 'No encontramos ese socio.');
            redirigir('/administracion/socios');
        }
        $pendientes = Cuota::delSocio($id, 'pendiente');

        Vista::mostrar('administracion/socios/ficha', [
            'titulo'     => $socio['nombre'],
            'socio'      => $socio,
            'pendientes' => $pendientes,
            'deuda'      => array_sum(array_column($pendientes, 'monto')),
            'pagadas'    => Cuota::delSocio($id, 'pagada'),
            'pagos'      => Cuota::pagosDelSocio($id),
        ]);
    }

    public function nuevo(): void
    {
        Vista::mostrar('administracion/socios/nuevo', ['titulo' => 'Ingresar socio']);
    }

    public function guardar(): void
    {
        $datos = $this->datosDelFormulario();
        guardar_formulario($datos);

        $errores = $this->validar($datos);
        $existente = rut_valido($datos['rut']) ? Socio::buscarPorRut($datos['rut']) : null;
        if ($existente && $existente['activo']) {
            $errores[] = 'Ya existe un socio activo con ese RUT.';
        }
        if ($datos['correo'] !== '' && Socio::existeCorreo($datos['correo'], $existente['id'] ?? null)) {
            $errores[] = 'Ese correo ya pertenece a otro socio (revise también la lista de eliminados).';
        }

        if ($errores) {
            mensaje('error', implode(' ', $errores));
            redirigir('/administracion/socios/nuevo');
        }

        $datos['clave'] = self::generarClave();

        // Si el RUT pertenecía a un socio eliminado, se reactiva con los datos nuevos
        if ($existente) {
            Socio::reactivar((int) $existente['id'], $datos);
            $id = (int) $existente['id'];
        } else {
            $id = Socio::crear($datos);
        }
        limpiar_formulario();

        if ($datos['correo'] !== '') {
            Correo::enviar($datos['correo'], 'Bienvenido(a) a la app de la Junta de Vecinos', 'bienvenida', [
                'nombre' => $datos['nombre'],
                'rut'    => rut_formato($datos['rut']),
                'clave'  => $datos['clave'],
                'enlace' => direccion('/'),
            ]);
        }

        mensaje('exito', sprintf(
            'Socio %s ingresado correctamente. Su clave temporal es: %s — Entréguesela al socio; podrá cambiarla en "Mi cuenta".',
            $datos['nombre'], $datos['clave']
        ));
        redirigir("/administracion/socios/$id");
    }

    public function editar(int $id): void
    {
        $socio = Socio::buscar($id);
        if (!$socio) {
            mensaje('error', 'No encontramos ese socio.');
            redirigir('/administracion/socios');
        }
        Vista::mostrar('administracion/socios/editar', ['titulo' => 'Editar socio', 'socio' => $socio]);
    }

    public function actualizar(int $id): void
    {
        $socio = Socio::buscar($id);
        if (!$socio) {
            redirigir('/administracion/socios');
        }

        $datos = $this->datosDelFormulario();
        guardar_formulario($datos);

        $errores = $this->validar($datos);
        if (rut_valido($datos['rut']) && Socio::existeRutEnOtro($datos['rut'], $id)) {
            $errores[] = 'Ese RUT ya pertenece a otro socio (revise también la lista de eliminados).';
        }
        if ($datos['correo'] !== '' && Socio::existeCorreo($datos['correo'], $id)) {
            $errores[] = 'Ese correo ya pertenece a otro socio.';
        }
        // Evita que la directiva se quite a sí misma el acceso de administrador
        if ($id === Sesion::idUsuario() && $datos['rol'] !== 'administrador') {
            $errores[] = 'No puede quitarse a sí mismo el acceso de directiva.';
        }

        if ($errores) {
            mensaje('error', implode(' ', $errores));
            redirigir("/administracion/socios/$id/editar");
        }

        Socio::actualizar($id, $datos);
        limpiar_formulario();
        mensaje('exito', 'Los datos de ' . $datos['nombre'] . ' fueron actualizados.');
        redirigir("/administracion/socios/$id");
    }

    public function eliminar(int $id): void
    {
        if ($id === Sesion::idUsuario()) {
            mensaje('error', 'No puede eliminar su propia cuenta.');
            redirigir('/administracion/socios');
        }
        $socio = Socio::buscar($id);
        if ($socio) {
            Socio::desactivar($id);
            mensaje('exito', "El socio {$socio['nombre']} fue eliminado. Su historial se conserva y puede reactivarlo desde \"Socios eliminados\".");
        }
        redirigir('/administracion/socios');
    }

    public function eliminados(): void
    {
        Vista::mostrar('administracion/socios/eliminados', [
            'titulo'  => 'Socios eliminados',
            'socios'  => Socio::listarEliminados(),
        ]);
    }

    public function reactivar(int $id): void
    {
        $socio = Socio::buscarIncluyendoEliminados($id);
        if ($socio && !$socio['activo']) {
            Socio::reactivarSinCambios($id);
            mensaje('exito', "{$socio['nombre']} fue reactivado(a). Puede ingresar con su clave de siempre.");
            redirigir("/administracion/socios/$id");
        }
        redirigir('/administracion/socios/eliminados');
    }

    /** Descarga la lista de socios (con los filtros aplicados) para abrir en Excel. */
    public function exportar(): void
    {
        [$buscar, $filtro] = $this->filtros();
        $socios = Socio::listarParaExportar($buscar, $filtro);

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="socios_' . $filtro . '_' . date('Y-m-d') . '.csv"');

        $salida = fopen('php://output', 'w');
        fwrite($salida, "\xEF\xBB\xBF"); // para que Excel muestre bien las tildes
        fputcsv($salida, ['RUT', 'Nombre', 'Correo', 'Teléfono', 'Dirección', 'Tipo', 'Socio desde', 'Cuotas pendientes', 'Deuda', 'Último ingreso a la app'], ';');
        foreach ($socios as $socio) {
            fputcsv($salida, [
                rut_formato($socio['rut']),
                $socio['nombre'],
                $socio['correo'],
                $socio['telefono'],
                $socio['direccion'],
                $socio['rol'] === 'administrador' ? 'Directiva' : 'Socio',
                fecha($socio['fecha_ingreso']),
                $socio['cuotas_pendientes'],
                $socio['deuda'],
                fecha($socio['ultimo_acceso'], true),
            ], ';');
        }
        fclose($salida);
    }

    /** Para socios sin correo que olvidaron su clave: se genera una temporal. */
    public function claveTemporal(int $id): void
    {
        $socio = Socio::buscar($id);
        if (!$socio) {
            redirigir('/administracion/socios');
        }
        $clave = self::generarClave();
        Socio::actualizarClave($id, $clave);
        mensaje('exito', "Nueva clave temporal para {$socio['nombre']}: $clave — Entréguesela al socio.");
        redirigir("/administracion/socios/$id");
    }

    /* ---------- Importar socios desde Excel (CSV) ---------- */

    public function formularioImportar(): void
    {
        Vista::mostrar('administracion/socios/importar', ['titulo' => 'Importar socios desde Excel']);
    }

    /** Descarga una plantilla para llenar en Excel. */
    public function plantilla(): void
    {
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="plantilla_socios.csv"');
        echo "\xEF\xBB\xBF";
        echo "RUT;Nombre;Correo;Telefono;Direccion\r\n";
        echo "12.345.678-5;María Soto González;maria@ejemplo.cl;+56 9 1234 5678;Pasaje Los Aromos 123\r\n";
    }

    /**
     * Lee un archivo CSV (Excel: "Guardar como" > "CSV UTF-8" o "CSV delimitado por comas")
     * con columnas: RUT; Nombre; Correo; Telefono; Direccion
     * A los socios con correo se les envía un enlace para crear su clave.
     */
    public function importar(): void
    {
        $archivo = $_FILES['archivo'] ?? null;
        if (!$archivo || $archivo['error'] !== UPLOAD_ERR_OK) {
            mensaje('error', 'Seleccione el archivo CSV para importar.');
            redirigir('/administracion/socios/importar');
        }

        set_time_limit(300); // 400+ socios puede tardar un poco
        $contenido = file_get_contents($archivo['tmp_name']);
        $contenido = preg_replace('/^\xEF\xBB\xBF/', '', $contenido);
        if (!mb_check_encoding($contenido, 'UTF-8')) {
            $contenido = mb_convert_encoding($contenido, 'UTF-8', 'Windows-1252'); // CSV antiguo de Excel
        }
        $lineas = preg_split('/\r\n|\r|\n/', trim($contenido));
        $separador = substr_count($lineas[0] ?? '', ';') >= substr_count($lineas[0] ?? '', ',') ? ';' : ',';

        $creados = 0;
        $omitidos = [];
        foreach ($lineas as $numeroLinea => $linea) {
            $columnas = array_map('trim', str_getcsv($linea, $separador));
            $rut = $columnas[0] ?? '';
            if ($numeroLinea === 0 && !rut_valido($rut)) {
                continue; // fila de títulos
            }
            if ($linea === '' || $rut === '') {
                continue;
            }

            $datos = [
                'rut'       => $rut,
                'nombre'    => $columnas[1] ?? '',
                'correo'     => filter_var($columnas[2] ?? '', FILTER_VALIDATE_EMAIL) ? $columnas[2] : '',
                'telefono'  => $columnas[3] ?? '',
                'direccion' => $columnas[4] ?? '',
                'clave'     => bin2hex(random_bytes(16)), // se reemplaza al crear su clave
            ];

            $fila = $numeroLinea + 1;
            if (!rut_valido($rut))                                    { $omitidos[] = "Fila $fila: RUT inválido ($rut)"; continue; }
            if (mb_strlen($datos['nombre']) < 3)                         { $omitidos[] = "Fila $fila: falta el nombre"; continue; }
            if (Socio::buscarPorRut($rut))                            { $omitidos[] = "Fila $fila: el RUT " . rut_formato($rut) . ' ya existe'; continue; }
            if ($datos['correo'] !== '' && Socio::existeCorreo($datos['correo'])) { $datos['correo'] = ''; }

            $id = Socio::crear($datos);
            $creados++;

            if ($datos['correo'] !== '') {
                $codigo = Socio::crearCodigoRecuperacion($id, 24 * 7); // válido 7 días
                Correo::enviar($datos['correo'], 'Bienvenido(a) a la app de la Junta de Vecinos', 'bienvenida', [
                    'nombre' => $datos['nombre'],
                    'rut'    => rut_formato($rut),
                    'clave'  => null,
                    'enlace' => direccion('/nueva-clave?codigo=' . $codigo),
                ]);
            }
        }

        Vista::mostrar('administracion/socios/importar', [
            'titulo'    => 'Importar socios desde Excel',
            'creados'   => $creados,
            'omitidos'  => $omitidos,
        ]);
    }

    /** Clave temporal fácil de dictar: 4 letras + 4 números (ej: kmtr4821). */
    private static function generarClave(): string
    {
        return substr(str_shuffle('abcdefghjkmnpqrstuvwxyz'), 0, 4) . random_int(1000, 9999);
    }

    /* ---------- Funciones internas ---------- */

    /** Lee los campos del formulario de socio (nuevo o editar). */
    private function datosDelFormulario(): array
    {
        return [
            'nombre'    => trim($_POST['nombre'] ?? ''),
            'rut'       => trim($_POST['rut'] ?? ''),
            'correo'    => trim($_POST['correo'] ?? ''),
            'telefono'  => trim($_POST['telefono'] ?? ''),
            'direccion' => trim($_POST['direccion'] ?? ''),
            'rol'       => ($_POST['rol'] ?? '') === 'administrador' ? 'administrador' : 'socio',
        ];
    }

    /** Reglas comunes para ingresar y editar un socio. Devuelve la lista de errores. */
    private function validar(array $datos): array
    {
        $errores = [];
        if (mb_strlen($datos['nombre']) < 3) {
            $errores[] = 'Escriba el nombre completo.';
        }
        if (!rut_valido($datos['rut'])) {
            $errores[] = 'El RUT no es válido. Revise el dígito verificador.';
        }
        if ($datos['correo'] !== '' && !filter_var($datos['correo'], FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'El correo no es válido.';
        }
        return $errores;
    }

    /** Lee la búsqueda y el filtro de la dirección (ej: ?buscar=ana&filtro=con_deuda). */
    private function filtros(): array
    {
        $buscar = trim($_GET['buscar'] ?? '');
        $filtro = $_GET['filtro'] ?? 'todos';
        return [$buscar, array_key_exists($filtro, self::FILTROS) ? $filtro : 'todos'];
    }
}

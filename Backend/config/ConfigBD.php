<?php
class ConfigBD
{
    public function getConexion()
    {
        $servidor = "aws-1-us-west-2.pooler.supabase.com";
        $puerto = "6543";
        $basedatos = "postgres";
        $usuario = "postgres.ycridjxdybxdmloefgse";
        $contrasenia = "Pichin1810_"; // Reemplaza [YOUR-DATABASE-PASSWORD]

        $dsn = "pgsql:host={$servidor};port={$puerto};dbname={$basedatos};sslmode=require";

        try {
            $conexionPdo = new PDO($dsn, $usuario, $contrasenia, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);

            $conexionPdo->exec("SET NAMES 'UTF8'");
            return $conexionPdo;
        } catch (PDOException $e) {
            throw new Exception("Error al conectar con Supabase (PostgreSQL): " . $e->getMessage());
        }
    }


    
}

// $servidor = "aws-1-us-west-2.pooler.supabase.com";
// $puerto = "6543";
// $basedatos = "postgres";
// $usuario = "postgres.ycridjxdybxdmloefgse";
// $contrasenia = "Pichin1810_"; // Reemplaza [YOUR-DATABASE-PASSWORD]

// $dsn = "pgsql:host={$servidor};port={$puerto};dbname={$basedatos};sslmode=require";

// try {
//     $conexionPdo = new PDO($dsn, $usuario, $contrasenia, [
//         PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
//         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
//         PDO::ATTR_EMULATE_PREPARES => false,
//     ]);

//     $conexionPdo->exec("SET NAMES 'UTF8'");
//     echo "conexion exitosa";
// } catch (PDOException $e) {
//     throw new Exception("Error al conectar con Supabase (PostgreSQL): " . $e->getMessage());
// }
?>

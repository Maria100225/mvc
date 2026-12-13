<?php
require_once __DIR__ . '/../config/BD.php';
class Rol extends BD {
    private static $tabla='rol';
    private $columnas=[
        'id'=>'pk',
        'nombre'=>'not_null'
    ];

    public $atributo=[];

    public function __construct(){
        parent::__construct();
        $this->atributo=[
            'id'=>0,
            'nombre'=>null
        ];
    }

    public function verificarDatos(null|array $valores = null){
        if( !isset($valores) ){
            if( isset($_REQUEST[self::$tabla] ) ){
                $valores= $_REQUEST[self::$tabla];
            }else{
                return null;
            }
        }

        foreach($this->columnas as $key => $value){
            if($value == 'not_null'){
                if( !array_key_exists($key , $valores) ){
                    return null;
                }
            }
        }
        return $valores;
    }

    public function actualizarAtributo(array $atributo){
        foreach($atributo as $key => $value){
            if( array_key_exists($key , $this->atributo) ){
                $this->atributo[$key]=$value;
            }
        }
    }

    public static function buscarId(int $id){
        $sql = "select * from ".self::$tabla." where id=$id limit 1";
        $modelo = new static();
        $valores = $modelo->select($sql);
        if( $modelo->registrosAfectados() > 0 ){
            $modelo->actualizarAtributo($valores[0]);
            return $modelo;
        }
        return null;
    }

    public static function buscarTodos(){
        $sql = "select * from ".self::$tabla;
        $valores = (new static())->select($sql); 
        $modelos = [];
        foreach($valores as $value){
            $n = new static();
            $n->actualizarAtributo($value); 
            $modelos[] = $n; 
        }
        return $modelos;
    }

    public static function buscarWhere(array $condicion){
       $condiciones = '';
       foreach($condicion as $con){
            $condiciones.= $con." ";
       } 
        $sql = "select * from ".self::$tabla." where ".$condiciones;
        $valores = (new static())->select($sql); 
        $modelos = [];
        foreach($valores as $value){
            $n = new static();
            $n->actualizarAtributo($value); 
            $modelos[] = $n; 
        }
        return $modelos; 
    }

    public function guardar(null|array $valores = null){
        $valores = $this->verificarDatos($valores);
        if( $valores == null)
        {  return 0;  }

        $col='';
        $val='';
        $params = []; 
        foreach($this->columnas as $key => $value){
            if( array_key_exists($key , $valores) ){
                $col .= ' '.$key.',';
                $val .= "?,";
                $params[]=$valores[$key];
            }
        }
        $col = substr($col, 0, -1);
        $val = substr($val, 0, -1);
        $sql = "insert into ".self::$tabla." ($col) values ( $val )";
        $idInsertado = $this->insert($sql, $params);
        
        if($idInsertado > 0){
            $this->atributo['id'] = $idInsertado;
            $this->actualizarAtributo($valores);
        }
        return $idInsertado;
    }

    public function actualizar(null|array $valores = null){
        $valores = $this->verificarDatos($valores);
        if( $valores == null)
        {  return 0;  }

        $val='';
        $params = []; 
        foreach($this->columnas as $key => $value){
            if( array_key_exists($key , $valores) ){
                    $val .= ' '.$key.'=?,';
                    $params[]=$valores[$key];
            }
        }
        $val = substr($val, 0, -1);
        $sql = "update ".self::$tabla." set $val where id=".$this->atributo['id'];
        $this->update($sql, $params);
        
        if($this->registrosAfectados() > 0){
            $this->actualizarAtributo($valores);
        }
        return $this->registrosAfectados();
    }

    public function eliminar(){
        $sql = "delete from ".self::$tabla." where id=".$this->atributo['id'];
        $this->delete($sql);
        return $this->registrosAfectados();
    }
}

/** Test  */
// $rol = new Rol();

// Guardar a través de POST y GET 
// http://localhost/mvc/models/Rol.php?opc=rol/guardar&rol[nombre]=Admin
// $rol->guardar();

// Directo
// $rol->guardar(['nombre'=> 'Admin']);

// Actualizar a través de POST y GET  
// http://localhost/mvc/models/Rol.php?opc=rol/actualizar&rol[nombre]=Admin
// $rol = Rol::buscarId(1); //Retorna un objeto rol que representa el registro
// $rol->actualizar();
// var_dump( $rol->atributo );

// Directo
// $rol = Rol::buscarId(1); 
// $rol->actualizar(['nombre'=> 'Admin']);
// var_dump( $rol->atributo );

// Eliminar
// $rol = Rol::buscarId(1); //Retorna un objeto rol que representa el registro
// $rol->eliminar(1);

// Mostrar buscarTodos
// $roles = $rol->buscarTodos(); //Retorna un arreglo de objetos rol que representa los registros
// var_dump( $roles );
// <hr>
// var_dump( $roles[0]->atributo );
?>
function Eliminar_producto(clave)
{if(confirm ("¿Estas seguro de que desea eliminar el platillo-bebida-postre?"))
    {   window.location.href='eliminar_platillo.php?Id_menu='+clave;
    }
    else
    {
        window.location.href='AlimentoMenu.php';
    }
} 
function Eliminar_cliente(clave)
{if(confirm ("¿Estas seguro de que desea eliminar al cliente?"))
    {   window.location.href='eliminar_cliente.php?Id_cliente='+clave;
    }
    else
    {
        window.location.href='Cliente.php';
    }
} 
function Eliminar_personal(clave)
{if(confirm ("¿Estas seguro de que desea eliminar al personal?"))
    {   window.location.href='eliminar_personal.php?Id_personal='+clave;
    }
    else
    {
        window.location.href='Personal.php';
    }
} 
function Eliminar_mesa(clave)
{if(confirm ("¿Estas seguro de que desea eliminar la mesa?"))
    {   window.location.href='eliminar_mesa.php?Id_mesa='+clave;
    }
    else
    {
        window.location.href='Mesa.php';
    }
} 
function Eliminar_pedido(clave)
{if(confirm ("¿Estas seguro de que desea eliminar el pedido?"))
    {   window.location.href='eliminar_pedido.php?Id_pedido='+clave;
    }
    else
    {
        window.location.href='Pedido.php';
    }
} 

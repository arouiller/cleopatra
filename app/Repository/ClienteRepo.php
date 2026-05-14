<?php
namespace App\Repository;

use App\Entity\Cliente;
use App\Entity\CuentaCorriente;
use Doctrine\ORM\EntityManager;

class ClienteRepo
{
    /**
     * @var string
     */
    private $class = 'App\Entity\Cliente';
    /**
     * @var EntityManager
     */
    private $em;
    
    
    public function __construct(EntityManager $em)
    {
        $this->em = $em;
        $this->repo = $this->em->getRepository($this->class);
    }
    
    public function buscarClientes(){
        $clientes = $this->repo->findAll();
        return $clientes;
    }
    
    
    public function create(Cliente $cliente)
    {
        $this->em->persist($cliente);
        $this->em->flush();
        
        $cuentaCorriente = new \App\Entity\CuentaCorriente();
        $cuentaCorriente->setSaldo(0);
        $cuentaCorriente->setEntidadId($cliente->id);
        
        $this->em->persist($cuentaCorriente);
        $this->em->flush();
    }
    
    public function update(Cliente $cliente, $data)
    {
        $cliente->setNombre($data['nombre']);
        $cliente->setId($data['id']);
        $this->em->persist($cliente);
        $this->em->flush();
    }
    
    public function PostOfId($id)
    {
        $repo = $this->em->getRepository($this->class);
        $clientes = $repo->find(2);
        $clientes->setNombre('ASIM');
        $this->em->persist($clientes);
        $this->em->flush();
        print_r($clientes);
        die;
    }
    
    public function delete(Cliente $cliente)
    {
        $this->em->remove($cliente);
        $this->em->flush();
    }
    
    /**
     * create Post
     * @return Post
     */
    private function prepareData($data)
    {
        return new Cliente($data);
    }
}


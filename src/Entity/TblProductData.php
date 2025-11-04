<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'tblProductData')]
class TblProductData
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer', name: 'intProductDataId')]
    private $id;

    #[ORM\Column(type: 'string', length: 50, name: 'strProductName')]
    private $name;

    #[ORM\Column(type: 'string', length: 255, name: 'strProductDesc')]
    private $desc;

    #[ORM\Column(type: 'string', length: 10, unique: true, name: 'strProductCode')]
    private $code;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2, name: 'decProductCost')]
    private $cost = 0.00;

    #[ORM\Column(type: 'integer', name: 'intProductStock')]
    private $stock = 0;

    #[ORM\Column(type: 'datetime', nullable: true, name: 'dtmAdded')]
    private $added;

    #[ORM\Column(type: 'datetime', nullable: true, name: 'dtmDiscontinued')]
    private $discontinued;

    public function getId()
    {
        return $this->id;
    }

    public function getName()
    {
        return $this->name;
    }

    public function setName($value)
    {
        $this->name = $value;

        return $this;
    }

    public function getDesc()
    {
        return $this->desc;
    }

    public function setDesc($value)
    {
        $this->desc = $value;

        return $this;
    }

    public function getCode()
    {
        return $this->code;
    }

    public function setCode($v)
    {
        $this->code = $v;

        return $this;
    }

    public function getCost()
    {
        return $this->cost;
    }

    public function setCost($c)
    {
        $this->cost = (float)$c;

        return $this;
    }

    public function getStock()
    {
        return $this->stock;
    }

    public function setStock($s)
    {
        $this->stock = (int)$s;

        return $this;
    }

    public function getAdded()
    {
        return $this->added;
    }

    public function setAdded($dt)
    {
        $this->added = $dt instanceof \DateTimeInterface ? $dt : new \DateTime($dt);

        return $this;
    }

    public function getDiscontinued()
    {
        return $this->discontinued;
    }

    public function setDiscontinued($dt)
    {
        $this->discontinued = $dt instanceof \DateTimeInterface ? $dt : ($dt ? new \DateTime($dt) : null);

        return $this;
    }
}

<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

/**
 * @ORM\Entity
 * @ORM\Table(name="products")
 */
class Product
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     */
    private $id;

    /** @ORM\Column(type="string", length=20, unique=true) */
    private $product_code;

    /** @ORM\Column(type="string", length=255) */
    private $product_name;

    /** @ORM\Column(type="text", nullable=true) */
    private $product_description;

    /** @ORM\Column(type="integer") */
    private $stock_level = 0;

    /** @ORM\Column(type="decimal", precision=10, scale=2) */
    private $price = 0.00;

    /** @ORM\Column(type="boolean") */
    private $discontinued = false;

    /** @ORM\Column(type="date", nullable=true) */
    private $discontinued_date;

    public function getId()
    {
        return $this->id;
    }

    public function getProductCode()
    {
        return $this->product_code;
    }

    public function setProductCode($code)
    {
        $this->product_code = $code;
        
        return $this;
    }

    public function getProductName()
    {
        return $this->product_name;
    }

    public function setProductName($name)
    {
        $this->product_name = $name;
        
        return $this;
    }

    public function getProductDescription()
    {
        return $this->product_description;
    }

    public function setProductDescription($desc)
    {
        $this->product_description = $desc;
        
        return $this;
    }

    public function getStockLevel()
    {
        return $this->stock_level;
    }

    public function setStockLevel($level)
    {
        $this->stock_level = (int)$level;
        
        return $this;
    }

    public function getPrice()
    {
        return $this->price;
    }

    public function setPrice($price)
    {
        $this->price = $price;
        
        return $this;
    }

    public function isDiscontinued()
    {
        return $this->discontinued;
    }

    public function setDiscontinued($discontinued)
    {
        $this->discontinued = (bool)$discontinued;
        
        return $this;
    }

    public function getDiscontinuedDate()
    {
        return $this->discontinued_date;
    }

    public function setDiscontinuedDate($date)
    {
        if ($date instanceof \DateTimeInterface) {
            $this->discontinued_date = $date;
        } elseif (is_string($date)) {
            $this->discontinued_date = new \DateTime($date);
        } elseif (empty($date)) {
            $this->discontinued_date = null;
        }
        
        return $this;
    }
}



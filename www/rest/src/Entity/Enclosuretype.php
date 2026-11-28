<?php



use Doctrine\ORM\Mapping as ORM;

/**
 * Enclosuretype
 *
 * @ORM\Table(name="enclosuretype", uniqueConstraints={@ORM\UniqueConstraint(name="type", columns={"type"})})
 * @ORM\Entity
 */
class Enclosuretype
{
    /**
     * @var int
     *
     * @ORM\Column(name="id", type="integer", nullable=false)
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="IDENTITY")
     */
    private $id;

    /**
     * @var string
     *
     * @ORM\Column(name="type", type="string", length=55, nullable=false)
     */
    private $type;



    /**
     * Get id.
     *
     * @return int
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set type.
     *
     * @param string $type
     *
     * @return Enclosuretype
     */
    public function setType($type)
    {
        $this->type = $type;

        return $this;
    }

    /**
     * Get type.
     *
     * @return string
     */
    public function getType()
    {
        return $this->type;
    }
}

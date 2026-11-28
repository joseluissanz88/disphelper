<?php



use Doctrine\ORM\Mapping as ORM;

/**
 * Enlosure
 *
 * @ORM\Table(name="enlosure", indexes={@ORM\Index(name="enlosure_ibfk_1", columns={"type"})})
 * @ORM\Entity
 */
class Enlosure
{
    /**
     * @var string
     *
     * @ORM\Column(name="name", type="string", length=55, nullable=false)
     */
    private $name;

    /**
     * @var \Enclosuretype
     *
     * @ORM\ManyToOne(targetEntity="Enclosuretype")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="type", referencedColumnName="id")
     * })
     */
    private $type;

    /**
     * @var \Users
     *
     * @ORM\Id
     * @ORM\GeneratedValue(strategy="NONE")
     * @ORM\OneToOne(targetEntity="Users")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="id", referencedColumnName="id")
     * })
     */
    private $id;



    /**
     * Set name.
     *
     * @param string $name
     *
     * @return Enlosure
     */
    public function setName($name)
    {
        $this->name = $name;

        return $this;
    }

    /**
     * Get name.
     *
     * @return string
     */
    public function getName()
    {
        return $this->name;
    }

    /**
     * Set type.
     *
     * @param \Enclosuretype|null $type
     *
     * @return Enlosure
     */
    public function setType(\Enclosuretype $type = null)
    {
        $this->type = $type;

        return $this;
    }

    /**
     * Get type.
     *
     * @return \Enclosuretype|null
     */
    public function getType()
    {
        return $this->type;
    }

    /**
     * Set id.
     *
     * @param \Users $id
     *
     * @return Enlosure
     */
    public function setId(\Users $id)
    {
        $this->id = $id;

        return $this;
    }

    /**
     * Get id.
     *
     * @return \Users
     */
    public function getId()
    {
        return $this->id;
    }
}

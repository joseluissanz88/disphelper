<?php



use Doctrine\ORM\Mapping as ORM;

/**
 * Reminderstatus
 *
 * @ORM\Table(name="reminderstatus", uniqueConstraints={@ORM\UniqueConstraint(name="state", columns={"state"})})
 * @ORM\Entity
 */
class Reminderstatus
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
     * @ORM\Column(name="state", type="string", length=55, nullable=false)
     */
    private $state;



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
     * Set state.
     *
     * @param string $state
     *
     * @return Reminderstatus
     */
    public function setState($state)
    {
        $this->state = $state;

        return $this;
    }

    /**
     * Get state.
     *
     * @return string
     */
    public function getState()
    {
        return $this->state;
    }
}

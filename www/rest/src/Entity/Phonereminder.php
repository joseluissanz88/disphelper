<?php



use Doctrine\ORM\Mapping as ORM;

/**
 * Phonereminder
 *
 * @ORM\Table(name="phonereminder", indexes={@ORM\Index(name="userphone", columns={"userphone"}), @ORM\Index(name="status", columns={"status"}), @ORM\Index(name="enclosure", columns={"enclosure"})})
 * @ORM\Entity
 */
class Phonereminder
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
     * @ORM\Column(name="reminder", type="string", length=500, nullable=false)
     */
    private $reminder;

    /**
     * @var \Enlosure
     *
     * @ORM\ManyToOne(targetEntity="Enlosure")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="enclosure", referencedColumnName="id")
     * })
     */
    private $enclosure;

    /**
     * @var \Deviceusermobile
     *
     * @ORM\ManyToOne(targetEntity="Deviceusermobile")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="userphone", referencedColumnName="id")
     * })
     */
    private $userphone;

    /**
     * @var \Reminderstatus
     *
     * @ORM\ManyToOne(targetEntity="Reminderstatus")
     * @ORM\JoinColumns({
     *   @ORM\JoinColumn(name="status", referencedColumnName="id")
     * })
     */
    private $status;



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
     * Set reminder.
     *
     * @param string $reminder
     *
     * @return Phonereminder
     */
    public function setReminder($reminder)
    {
        $this->reminder = $reminder;

        return $this;
    }

    /**
     * Get reminder.
     *
     * @return string
     */
    public function getReminder()
    {
        return $this->reminder;
    }

    /**
     * Set enclosure.
     *
     * @param \Enlosure|null $enclosure
     *
     * @return Phonereminder
     */
    public function setEnclosure(\Enlosure $enclosure = null)
    {
        $this->enclosure = $enclosure;

        return $this;
    }

    /**
     * Get enclosure.
     *
     * @return \Enlosure|null
     */
    public function getEnclosure()
    {
        return $this->enclosure;
    }

    /**
     * Set userphone.
     *
     * @param \Deviceusermobile|null $userphone
     *
     * @return Phonereminder
     */
    public function setUserphone(\Deviceusermobile $userphone = null)
    {
        $this->userphone = $userphone;

        return $this;
    }

    /**
     * Get userphone.
     *
     * @return \Deviceusermobile|null
     */
    public function getUserphone()
    {
        return $this->userphone;
    }

    /**
     * Set status.
     *
     * @param \Reminderstatus|null $status
     *
     * @return Phonereminder
     */
    public function setStatus(\Reminderstatus $status = null)
    {
        $this->status = $status;

        return $this;
    }

    /**
     * Get status.
     *
     * @return \Reminderstatus|null
     */
    public function getStatus()
    {
        return $this->status;
    }
}

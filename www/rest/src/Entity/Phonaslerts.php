<?php



use Doctrine\ORM\Mapping as ORM;

/**
 * Phonaslerts
 *
 * @ORM\Table(name="phonaslerts", uniqueConstraints={@ORM\UniqueConstraint(name="creationdate", columns={"creationdate", "userphone"})}, indexes={@ORM\Index(name="userphone", columns={"userphone"})})
 * @ORM\Entity
 */
class Phonaslerts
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
     * @ORM\Column(name="message", type="string", length=255, nullable=false)
     */
    private $message;

    /**
     * @var \DateTime
     *
     * @ORM\Column(name="creationdate", type="datetime", nullable=false)
     */
    private $creationdate;

    /**
     * @var \DateTime|null
     *
     * @ORM\Column(name="responsedate", type="datetime", nullable=true)
     */
    private $responsedate;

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
     * Get id.
     *
     * @return int
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set message.
     *
     * @param string $message
     *
     * @return Phonaslerts
     */
    public function setMessage($message)
    {
        $this->message = $message;

        return $this;
    }

    /**
     * Get message.
     *
     * @return string
     */
    public function getMessage()
    {
        return $this->message;
    }

    /**
     * Set creationdate.
     *
     * @param \DateTime $creationdate
     *
     * @return Phonaslerts
     */
    public function setCreationdate($creationdate)
    {
        $this->creationdate = $creationdate;

        return $this;
    }

    /**
     * Get creationdate.
     *
     * @return \DateTime
     */
    public function getCreationdate()
    {
        return $this->creationdate;
    }

    /**
     * Set responsedate.
     *
     * @param \DateTime|null $responsedate
     *
     * @return Phonaslerts
     */
    public function setResponsedate($responsedate = null)
    {
        $this->responsedate = $responsedate;

        return $this;
    }

    /**
     * Get responsedate.
     *
     * @return \DateTime|null
     */
    public function getResponsedate()
    {
        return $this->responsedate;
    }

    /**
     * Set userphone.
     *
     * @param \Deviceusermobile|null $userphone
     *
     * @return Phonaslerts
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
}

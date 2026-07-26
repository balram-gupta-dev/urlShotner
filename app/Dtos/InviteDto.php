<?php

namespace App\Dtos;

class InviteDto
{
    private ?string $email;

    private ?string $company;

    private ?string $token;

    private ?int $role;
    
    private ?int $invited_by_user_id;

    public function toArray(): array
    {
        $data = [
            'email' => $this->email,
            'company' => $this->company,
            'token' => $this->token,
            'role' => $this->role,
            'invited_by_user_id' => $this->invited_by_user_id
        ];
        return $data->filter(fn ($value) => $value !== null);
    }

    /**
     * Get the value of email
     *
     * @return ?string
     */
    public function getEmail(): ?string
    {
        return $this->email;
    }

    /**
     * Set the value of email
     *
     * @param ?string $email
     *
     * @return self
     */
    public function setEmail(?string $email): self
    {
        $this->email = $email;

        return $this;
    }

    /**
     * Get the value of company
     *
     * @return ?string
     */
    public function getCompany(): ?string
    {
        return $this->company;
    }

    /**
     * Set the value of company
     *
     * @param ?string $company
     *
     * @return self
     */
    public function setCompany(?string $company): self
    {
        $this->company = $company;

        return $this;
    }

    /**
     * Get the value of role
     *
     * @return ?int
     */
    public function getRole(): ?int
    {
        return $this->role;
    }

    /**
     * Set the value of role
     *
     * @param ?int $role
     *
     * @return self
     */
    public function setRole(?int $role): self
    {
        $this->role = $role;

        return $this;
    }

    /**
     * Get the value of invited_by_user_id
     *
     * @return ?int
     */
    public function getInvitedByUserId(): ?int
    {
        return $this->invited_by_user_id;
    }

    /**
     * Set the value of invited_by_user_id
     *
     * @param ?int $invited_by_user_id
     *
     * @return self
     */
    public function setInvitedByUserId(?int $invited_by_user_id): self
    {
        $this->invited_by_user_id = $invited_by_user_id;

        return $this;
    }
}
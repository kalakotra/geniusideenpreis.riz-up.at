<?php

namespace app\RegistrationForm;

use SilverStripe\MultiForm\Models\MultiFormStep;

/**
 * Step order comes from RegistrationForm::stepSequence() instead of static
 * $next_steps, because the number of team member steps depends on the
 * "Teammitglieder" answer in RegistrationForm_Step2.
 */
trait RegistrationStepSequence
{
    public function getNextStep()
    {
        $sequence = RegistrationForm::stepSequence((int) $this->SessionID);
        $index = array_search(static::class, $sequence, true);

        return ($index !== false && isset($sequence[$index + 1])) ? $sequence[$index + 1] : false;
    }

    public function getPreviousStep()
    {
        $sequence = RegistrationForm::stepSequence((int) $this->SessionID);
        $index = array_search(static::class, $sequence, true);

        return ($index !== false && $index > 0) ? $sequence[$index - 1] : null;
    }

    public function getNextStepFromDatabase()
    {
        $next = $this->getNextStep();
        if (!$next || !$this->SessionID) {
            return null;
        }
        $step = $next::get()->filter('SessionID', $this->SessionID)->first();

        return $step instanceof MultiFormStep ? $step : null;
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('subjects')->insert([
            // Functions and Their Graphs
            ['name' => 'Definition of a Function', 'category' => 'Functions and Their Graphs'],
            ['name' => 'Domain and range', 'category' => 'Functions and Their Graphs'],
            ['name' => 'Function notation', 'category' => 'Functions and Their Graphs'],
            ['name' => 'Plotting functions', 'category' => 'Functions and Their Graphs'],
            ['name' => 'Intercepts (x- and y-)', 'category' => 'Functions and Their Graphs'],
            ['name' => 'Symmetry (even, odd functions)', 'category' => 'Functions and Their Graphs'],
            ['name' => 'Vertical and horizontal shifts', 'category' => 'Functions and Their Graphs'],
            ['name' => 'Stretching and compressing', 'category' => 'Functions and Their Graphs'],
            ['name' => 'Reflections', 'category' => 'Functions and Their Graphs'],
            ['name' => 'Vertical asymptotes', 'category' => 'Functions and Their Graphs'],
            ['name' => 'Horizontal/oblique asymptotes', 'category' => 'Functions and Their Graphs'],
            ['name' => 'End behavior of functions', 'category' => 'Functions and Their Graphs'],
        
            // Rational, Exponential, and Logarithmic Functions
            ['name' => 'Zeros and asymptotes', 'category' => 'Rational, Exponential, and Logarithmic Functions'],
            ['name' => 'Graphing rational functions', 'category' => 'Rational, Exponential, and Logarithmic Functions'],
            ['name' => 'Applications in real-world problems', 'category' => 'Rational, Exponential, and Logarithmic Functions'],
            ['name' => 'Properties and graphs', 'category' => 'Rational, Exponential, and Logarithmic Functions'],
            ['name' => 'Exponential growth and decay', 'category' => 'Rational, Exponential, and Logarithmic Functions'],
            ['name' => 'Compound interest applications', 'category' => 'Rational, Exponential, and Logarithmic Functions'],
            ['name' => 'Properties of logarithms', 'category' => 'Rational, Exponential, and Logarithmic Functions'],
            ['name' => 'Change of base formula', 'category' => 'Rational, Exponential, and Logarithmic Functions'],
            ['name' => 'Graphs of logarithmic functions', 'category' => 'Rational, Exponential, and Logarithmic Functions'],
            ['name' => 'Exponential equations', 'category' => 'Rational, Exponential, and Logarithmic Functions'],
            ['name' => 'Logarithmic equations', 'category' => 'Rational, Exponential, and Logarithmic Functions'],
            ['name' => 'Applications in finance and science', 'category' => 'Rational, Exponential, and Logarithmic Functions'],
        
            // Logic
            ['name' => 'Propositions', 'category' => 'Logic'],
            ['name' => 'Negation, conjunction, disjunction', 'category' => 'Logic'],
            ['name' => 'Implication and equivalence', 'category' => 'Logic'],
            ['name' => 'Predicate Logic', 'category' => 'Logic'],
            ['name' => 'Quantifiers', 'category' => 'Logic'],
            ['name' => 'Propositional Equivalence', 'category' => 'Logic'],
            ['name' => 'Predicate Equivalence', 'category' => 'Logic'],
            ['name' => 'Translations and Substitutions', 'category' => 'Logic'],
            ['name' => 'Arguments and their validities', 'category' => 'Logic'],
            ['name' => 'Logical Equivalence', 'category' => 'Logic'],
            ['name' => 'Logical Consequence', 'category' => 'Logic'],
            ['name' => 'Proof and Indirect Reasoning', 'category' => 'Logic'],
            ['name' => 'Arguments with Disjunctions', 'category' => 'Logic'],
            ['name' => 'Indirect Reasoning', 'category' => 'Logic'],
            ['name' => 'Counterexamples', 'category' => 'Logic'],
            ['name' => 'Universal and Existential Quantifiers', 'category' => 'Logic'],
            ['name' => 'Introduction and Elimination Rules', 'category' => 'Logic'],
        ]);
    }
}

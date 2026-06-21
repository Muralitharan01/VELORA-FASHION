import React, { InputHTMLAttributes, forwardRef } from "react";
import { cn } from "../../lib/utils";

export interface InputProps extends InputHTMLAttributes<HTMLInputElement> {
  label?: string;
  error?: string;
  helperText?: string;
}

const Input = forwardRef<HTMLInputElement, InputProps>(
  ({ className, type = "text", label, error, helperText, ...props }, ref) => {
    return (
      <div className="w-full flex flex-col gap-1.5">
        {label ? (
          <label className="text-xs uppercase tracking-wider text-charcoal/80 font-medium">
            {label}
          </label>
        ) : null}
        <input
          type={type}
          ref={ref}
          className={cn(
            "w-full bg-cream-light/60 border border-charcoal/10 px-4 py-3 text-sm transition-all duration-300 placeholder:text-neutral-400 focus:outline-none focus:border-gold focus:ring-1 focus:ring-gold disabled:cursor-not-allowed disabled:opacity-50",
            {
              "border-red-600 focus:border-red-600 focus:ring-red-600": error,
            },
            className
          )}
          {...props}
        />
        {error ? (
          <span className="text-xs text-red-600 tracking-wide">{error}</span>
        ) : helperText ? (
          <span className="text-xs text-neutral-500 tracking-wide">{helperText}</span>
        ) : null}
      </div>
    );
  }
);

Input.displayName = "Input";

export default Input;
